<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Tax;
use Illuminate\Database\Seeder;

class TaxSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();
        if (! $branch) {
            return;
        }

        $taxes = [
            ['name' => 'No Tax',  'percentage' => 0.00,  'is_active' => true],
            ['name' => 'PPN 11%', 'percentage' => 11.00, 'is_active' => true],
            ['name' => 'PPN 12%', 'percentage' => 12.00, 'is_active' => true],
        ];

        foreach ($taxes as $data) {
            Tax::firstOrCreate(
                ['branch_id' => $branch->id, 'name' => $data['name']],
                array_merge($data, ['branch_id' => $branch->id])
            );
        }
    }
}
