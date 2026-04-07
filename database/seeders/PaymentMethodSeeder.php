<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();
        if (! $branch) {
            return;
        }

        $methods = [
            ['name' => 'Cash',          'type' => 'cash',          'is_active' => true],
            ['name' => 'Bank Transfer', 'type' => 'bank_transfer', 'is_active' => true],
            ['name' => 'GoPay',         'type' => 'e_wallet',      'is_active' => true],
            ['name' => 'OVO',           'type' => 'e_wallet',      'is_active' => true],
            ['name' => 'QRIS',          'type' => 'e_wallet',      'is_active' => true],
            ['name' => 'Credit Card',   'type' => 'credit_card',   'is_active' => true],
        ];

        foreach ($methods as $data) {
            PaymentMethod::firstOrCreate(
                ['branch_id' => $branch->id, 'name' => $data['name']],
                array_merge($data, ['branch_id' => $branch->id])
            );
        }
    }
}
