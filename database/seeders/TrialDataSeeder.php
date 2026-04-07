<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Item;
use App\Models\PaymentMethod;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Shift;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrialDataSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();
        $user = User::where('email', 'admin@pos.com')->first();
        $customer = Customer::first();
        $supplier = Supplier::first();
        $paymentMethod = PaymentMethod::first();
        $items = Item::take(2)->get();

        if (!$branch || !$user) return;

        // 1. Create a Shift
        $shift = Shift::create([
            'branch_id' => $branch->id,
            'user_id' => $user->id,
            'start_time' => now()->subHours(2),
            'starting_cash' => 500000,
            'status' => 'open',
        ]);

        // 2. Create a Transaction (Reduces Stock)
        DB::beginTransaction();
        try {
            $totalAmount = 0;
            $taxAmount = 0;

            foreach ($items as $item) {
                $qty = 2; // Stock 100 -> 98
                $subtotal = $item->selling_price * $qty;
                $tax = $subtotal * 0.11;

                $totalAmount += $subtotal;
                $taxAmount += $tax;
            }

            $payableAmount = $totalAmount + $taxAmount;

            $transaction = Transaction::create([
                'branch_id' => $branch->id,
                'user_id' => $user->id,
                'shift_id' => $shift->id,
                'customer_id' => $customer?->id,
                'payment_method_id' => $paymentMethod?->id,
                'total_amount' => $totalAmount,
                'tax_amount' => $taxAmount,
                'payable_amount' => $payableAmount,
                'paid_amount' => $payableAmount,
                'change_amount' => 0,
                'status' => 'paid',
                'notes' => 'Seeded trial transaction',
            ]);

            foreach ($items as $item) {
                $qty = 2;
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'item_id' => $item->id,
                    'quantity' => $qty,
                    'unit_price' => $item->selling_price,
                    'subtotal' => $item->selling_price * $qty,
                    'tax_amount' => ($item->selling_price * $qty) * 0.11,
                    'total' => ($item->selling_price * $qty) * 1.11,
                ]);
            }

            $shift->increment('total_sales', $payableAmount);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        // 3. Create a Purchase Order (Increases Stock)
        $po = PurchaseOrder::create([
            'branch_id' => $branch->id,
            'user_id' => $user->id,
            'supplier_id' => $supplier?->id,
            'po_number' => PurchaseOrder::generatePoNumber($branch->id),
            'order_date' => now(),
            'status' => 'received', // Set to received immediately in seeder
            'subtotal' => 0,
            'tax_amount' => 0,
            'total_amount' => 0,
        ]);

        foreach ($items as $item) {
            $qty = 10; // Stock 98 -> 108
            $po->items()->create([
                'item_id' => $item->id,
                'quantity_ordered' => $qty,
                'quantity_received' => $qty,
                'unit_price' => $item->purchase_price,
                'tax_amount' => 0,
                'subtotal' => $item->purchase_price * $qty,
            ]);
            
            // Manual increment in seeder since Observer might not fire due to event discovery phase
            $item->increment('stock', $qty);
        }

        $po->recalculateTotals();
    }
}
