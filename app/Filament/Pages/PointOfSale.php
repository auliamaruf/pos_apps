<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Item;
use App\Models\PaymentMethod;
use App\Models\Shift;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Discount;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use UnitEnum;
use BackedEnum;

class PointOfSale extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-computer-desktop';

    protected string $view = 'filament.pages.pos';

    protected static string | UnitEnum | null $navigationGroup = 'Point of Sale';

    protected static ?int $navigationSort = 1;

    public $search = '';
    public $category_id = '';
    public $cart = [];
    public $customer_id = '';
    public $payment_method_id = '';
    public $paid_amount = 0;
    public $notes = '';
    public $discount_code = '';
    public $appliedDiscounts = [];
    public $activeShift = null;
    public $transactionIdForModal = null;

    public function mount()
    {
        return redirect()->route('pos.terminal');
    }

    public function checkShift()
    {
        $this->activeShift = Shift::where('user_id', auth()->id())
            ->where('status', 'open')
            ->first();
    }

    public function clearCart()
    {
        $this->cart = [];
        Notification::make()->title('Cart cleared')->success()->send();
    }

    public function selectQuickPaidAmount($amount)
    {
        $this->paid_amount = $amount;
    }

    public function openShift()
    {
        $this->activeShift = Shift::create([
            'branch_id' => auth()->user()->branch_id,
            'user_id' => auth()->id(),
            'start_time' => now(),
            'starting_cash' => 0,
            'status' => 'open',
        ]);

        Notification::make()->title('Shift started successfully')->success()->send();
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

    public function addToCart($itemId)
    {
        if (!$this->activeShift) {
            Notification::make()->title('Shift is not open')->danger()->send();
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
            Notification::make()->title('Invalid promo code')->danger()->send();
            return;
        }

        if (!$discount->isValidForAmount($this->total)) {
            Notification::make()->title('Requirements not met for this promo')->danger()->send();
            return;
        }

        // Check if already applied
        if (collect($this->appliedDiscounts)->contains('id', $discount->id)) {
            Notification::make()->title('Promo already applied')->warning()->send();
            return;
        }

        // Multi-discount stacking logic
        if (!$discount->is_combinable || collect($this->appliedDiscounts)->contains('is_combinable', false)) {
            $this->appliedDiscounts = [];
            Notification::make()->title('Other promos removed as this one cannot be combined')->info()->send();
        }

        $this->appliedDiscounts[] = $discount->toArray();
        $this->discount_code = '';
        Notification::make()->title('Promo applied: ' . $discount->name)->success()->send();
    }

    public function removeDiscount($discountId)
    {
        $this->appliedDiscounts = collect($this->appliedDiscounts)
            ->reject(fn($d) => $d['id'] == $discountId)
            ->toArray();
        Notification::make()->title('Promo removed')->info()->send();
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
        if (empty($this->appliedDiscounts)) return 0;

        $runningTotal = $this->total;
        $totalDiscount = 0;

        // Sort by priority to ensure safe calculation
        $discounts = collect($this->appliedDiscounts)->sortBy('priority');

        foreach ($discounts as $dData) {
            $discountModel = new Discount($dData);
            $amount = $discountModel->calculateDiscount($runningTotal);
            $totalDiscount += $amount;
            // Note: Decide if discounts reduce the base for next discount or not
            // For now, they apply to the subtotal before tax to keep it simple
        }

        return $totalDiscount;
    }

    public function getPayableAmountProperty()
    {
        return max(0, $this->total + $this->tax_total - $this->discountTotal);
    }

    public function getChangeAmountProperty()
    {
        return max(0, (float)$this->paid_amount - $this->payable_amount);
    }

    public function checkout()
    {
        if (!$this->activeShift) {
            Notification::make()->title('Shift is not open')->danger()->send();
            return;
        }

        if (empty($this->cart)) {
            Notification::make()->title('Cart is empty')->danger()->send();
            return;
        }

        if (empty($this->payment_method_id)) {
            Notification::make()->title('Please select a payment method')->danger()->send();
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

            // Save applied discounts
            foreach ($this->appliedDiscounts as $dData) {
                $discount = Discount::find($dData['id']);
                $amount = $discount->calculateDiscount($this->total); // Recalculate for safety
                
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

            // Update shift total sales
            $this->activeShift->increment('total_sales', $this->payable_amount);

            DB::commit();

            Notification::make()->title('Transaction successful')->success()->send();
            
            $this->reset(['cart', 'customer_id', 'payment_method_id', 'paid_amount', 'notes', 'appliedDiscounts', 'discount_code']);
            
            $this->transactionIdForModal = $transaction->id;
            $this->dispatch('open-modal', id: 'pdf-preview-modal');

        } catch (\Exception $e) {
            DB::rollBack();
            Notification::make()->title('Error: ' . $e->getMessage())->danger()->send();
        }
    }

    public function downloadInvoice($transactionId)
    {
        $transaction = Transaction::with(['branch', 'user', 'customer', 'items.item'])->find($transactionId);

        if (!$transaction) return;

        $pdf = Pdf::loadView('pdf.invoice', ['transaction' => $transaction]);
        
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, "invoice-{$transaction->invoice_number}.pdf");
    }
}
