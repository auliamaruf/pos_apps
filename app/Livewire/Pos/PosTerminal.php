<?php

namespace App\Livewire\Pos;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Discount;
use App\Models\Item;
use App\Models\PaymentMethod;
use App\Models\Shift;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

class PosTerminal extends Component
{
    public $search = '';
    public $category_id = '';
    public $cart = [];
    public $customer_id = '';
    public $payment_method_id = '';
    public $paid_amount = '';
    public $notes = '';
    public $discount_code = '';
    public $appliedDiscounts = [];
    public $activeShift = null;
    
    public $starting_cash = '';
    public $closing_notes = '';
    
    public $audioEnabled = true;
    public $primaryColor = '#6366f1';
    public $showSettings = false;
    public $viewMode = 'grid'; // grid or list
    public $locale = 'id';

    public function boot()
    {
        if (session()->has('pos_locale')) {
            app()->setLocale(session('pos_locale'));
        } else {
            app()->setLocale('id');
        }
    }

    public function mount()
    {
        $this->locale = session('pos_locale', 'id');
        $this->checkShift();
        // Default audio setting from localStorage if possible (handled in blade usually, but let's init here)
    }

    public function updatedLocale($value)
    {
        session(['pos_locale' => $value]);
        app()->setLocale($value);
    }

    public function checkShift()
    {
        $this->activeShift = Shift::where('user_id', auth()->id())
            ->where('status', 'open')
            ->first();
    }

    public function startShift()
    {
        $cash = is_numeric($this->starting_cash) ? (float)$this->starting_cash : 0;

        $this->activeShift = Shift::create([
            'branch_id' => auth()->user()->branch_id,
            'user_id' => auth()->id(),
            'start_time' => now(),
            'starting_cash' => $cash,
            'status' => 'open',
        ]);

        Notification::make()->title(__('pos.shift_started'))->success()->send();
    }

    public function closeShift()
    {
        if (!$this->activeShift) return;

        $this->activeShift->update([
            'end_time' => now(),
            'status' => 'closed',
        ]);

        $this->activeShift = null;
        $this->showSettings = false;
        Notification::make()->title(__('pos.shift_closed'))->success()->send();
    }

    public function toggleAudio()
    {
        $this->audioEnabled = !$this->audioEnabled;
        $this->dispatch('sync-audio-setting', enabled: $this->audioEnabled);
    }

    public function addToCart($itemId)
    {
        if (!$this->activeShift) {
            Notification::make()->title(__('pos.shift_not_open'))->danger()->send();
            return;
        }

        $item = Item::find($itemId);
        if (!$item) return;

        if (collect($this->cart)->contains('id', $itemId)) {
            $this->cart = collect($this->cart)->map(function ($cartItem) use ($itemId) {
                if ($cartItem['id'] == $itemId) {
                    $cartItem['quantity']++;
                }
                return $cartItem;
            })->toArray();
        } else {
            $this->cart[] = [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->selling_price,
                'quantity' => 1,
                'tax_rate' => $item->tax?->percentage ?? 0,
            ];
        }

        $this->dispatch('play-beep', frequency: 800, duration: 0.05);
    }

    public function removeFromCart($itemId)
    {
        $this->cart = collect($this->cart)->reject(fn($item) => $item['id'] == $itemId)->toArray();
    }

    public function updateQuantity($itemId, $quantity)
    {
        if ($quantity <= 0) {
            $this->removeFromCart($itemId);
            return;
        }

        $this->cart = collect($this->cart)->map(function ($cartItem) use ($itemId, $quantity) {
            if ($cartItem['id'] == $itemId) {
                $cartItem['quantity'] = $quantity;
            }
            return $cartItem;
        })->toArray();
    }

    public function applyDiscount()
    {
        if (empty($this->discount_code)) return;

        $discount = Discount::where('code', $this->discount_code)
            ->where('is_active', true)
            ->where('branch_id', auth()->user()->branch_id)
            ->first();

        if (!$discount) {
            Notification::make()->title(__('pos.invalid_promo'))->danger()->send();
            return;
        }

        if (!$discount->isValidForAmount($this->total)) {
            Notification::make()->title(__('pos.requirements_not_met'))->danger()->send();
            return;
        }

        if (collect($this->appliedDiscounts)->contains('id', $discount->id)) {
            Notification::make()->title(__('pos.promo_already_applied'))->warning()->send();
            return;
        }

        if (!$discount->is_combinable || collect($this->appliedDiscounts)->contains('is_combinable', false)) {
            $this->appliedDiscounts = [];
        }

        $this->appliedDiscounts[] = $discount->toArray();
        $this->discount_code = '';
        
        $this->dispatch('play-beep', frequency: 1200, duration: 0.1);
        Notification::make()->title(__('pos.promo_applied') . ' ' . $discount->name)->success()->send();
    }

    public function removeDiscount($discountId)
    {
        $this->appliedDiscounts = collect($this->appliedDiscounts)
            ->reject(fn($d) => $d['id'] == $discountId)
            ->toArray();
    }

    public function getItemsProperty()
    {
        return Item::query()
            ->where('is_active', true)
            ->when($this->search, fn($q) => $q->where('name', 'LIKE', "%{$this->search}%")->orWhere('sku', 'LIKE', "%{$this->search}%"))
            ->when($this->category_id, fn($q) => $q->where('category_id', $this->category_id))
            ->get();
    }

    public function getCategoriesProperty()
    {
        return Category::all();
    }

    public function getCustomersProperty()
    {
        return Customer::where('is_active', true)->get();
    }

    public function getPaymentMethodsProperty()
    {
        return PaymentMethod::where('is_active', true)->get();
    }

    public function getTotalProperty()
    {
        return collect($this->cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function getTaxTotalProperty()
    {
        return collect($this->cart)->sum(fn($item) => ($item['price'] * $item['quantity']) * ($item['tax_rate'] / 100));
    }

    public function getDiscountTotalProperty()
    {
        $runningTotal = $this->total;
        $totalDiscount = 0;
        $discounts = collect($this->appliedDiscounts)->sortBy('priority');

        foreach ($discounts as $dData) {
            $discountModel = new Discount($dData);
            $amount = $discountModel->calculateDiscount($runningTotal);
            $totalDiscount += $amount;
        }

        return $totalDiscount;
    }

    public function getPayableAmountProperty()
    {
        return max(0, $this->total + $this->tax_total - $this->discountTotal);
    }

    public function getChangeAmountProperty()
    {
        $paid = is_numeric($this->paid_amount) ? (float)$this->paid_amount : 0;
        return max(0, $paid - $this->payable_amount);
    }

    public function checkout()
    {
        if (!$this->activeShift) {
            Notification::make()->title(__('pos.shift_not_open'))->danger()->send();
            return;
        }

        if (empty($this->cart)) {
            Notification::make()->title(__('pos.cart_empty'))->danger()->send();
            return;
        }

        if (empty($this->payment_method_id)) {
            Notification::make()->title(__('pos.select_payment'))->danger()->send();
            return;
        }

        $cash = is_numeric($this->paid_amount) ? (float)$this->paid_amount : 0;
        if ($cash < $this->payable_amount) {
            Notification::make()->title(__('pos.insufficient_funds'))->danger()->send();
            return;
        }

        try {
            DB::beginTransaction();

            $transaction = Transaction::create([
                'branch_id' => auth()->user()->branch_id,
                'user_id' => auth()->id(),
                'shift_id' => $this->activeShift->id,
                'customer_id' => $this->customer_id ?: null,
                'payment_method_id' => $this->payment_method_id,
                'total_amount' => $this->total,
                'tax_amount' => $this->tax_total,
                'discount_amount' => $this->discountTotal,
                'payable_amount' => $this->payable_amount,
                'paid_amount' => (float)$this->paid_amount,
                'change_amount' => $this->change_amount,
                'status' => 'paid',
                'notes' => $this->notes,
            ]);

            foreach ($this->appliedDiscounts as $dData) {
                $discount = Discount::find($dData['id']);
                $amount = $discount->calculateDiscount($this->total);
                $transaction->discounts()->attach($discount->id, ['amount' => $amount]);
                $discount->increment('used_count');
            }

            foreach ($this->cart as $cartItem) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'item_id' => $cartItem['id'],
                    'quantity' => $cartItem['quantity'],
                    'unit_price' => $cartItem['price'],
                    'subtotal' => $cartItem['price'] * $cartItem['quantity'],
                    'tax_amount' => ($cartItem['price'] * $cartItem['quantity']) * ($cartItem['tax_rate'] / 100),
                    'total' => ($cartItem['price'] * $cartItem['quantity']) * (1 + $cartItem['tax_rate'] / 100),
                ]);
            }

            $this->activeShift->increment('total_sales', $this->payable_amount);

            DB::commit();

            $this->dispatch('play-beep', frequency: 1500, duration: 0.3);
            $this->dispatch('print-receipt', transaction_id: $transaction->id);
            
            Notification::make()->title(__('pos.transaction_success'))->success()->send();
            
            $this->reset(['cart', 'customer_id', 'payment_method_id', 'paid_amount', 'notes', 'appliedDiscounts', 'discount_code']);

        } catch (\Exception $e) {
            DB::rollBack();
            Notification::make()->title(__('pos.error') . ' ' . $e->getMessage())->danger()->send();
        }
    }

    #[Layout('layouts.pos')]
    public function render()
    {
        return view('livewire.pos.pos-terminal');
    }
}
