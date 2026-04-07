<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Item;
use App\Models\Tax;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();
        if (! $branch) return;

        $categories = Category::where('branch_id', $branch->id)->get();
        $units = Unit::all();
        $taxes = Tax::all();

        $items = [
            [
                'name' => 'Kopi Kapal Api 165g',
                'sku' => 'ITM-001',
                'category_name' => 'Beverage',
                'unit_name' => 'PCS',
                'purchase_price' => 12000,
                'selling_price' => 15000,
                'stock' => 100,
                'minimum_stock' => 10,
            ],
            [
                'name' => 'Indomie Goreng',
                'sku' => 'ITM-002',
                'category_name' => 'Food',
                'unit_name' => 'PCS',
                'purchase_price' => 2500,
                'selling_price' => 3500,
                'stock' => 500,
                'minimum_stock' => 50,
            ],
            [
                'name' => 'Teh Botol Sosro 250ml',
                'sku' => 'ITM-003',
                'category_name' => 'Beverage',
                'unit_name' => 'BOTOL',
                'purchase_price' => 3000,
                'selling_price' => 5000,
                'stock' => 200,
                'minimum_stock' => 20,
            ],
            [
                'name' => 'Buku Sinar Dunia 38 Lembar',
                'sku' => 'ITM-004',
                'category_name' => 'Stationery',
                'unit_name' => 'PCS',
                'purchase_price' => 3500,
                'selling_price' => 5000,
                'stock' => 300,
                'minimum_stock' => 30,
            ],
            [
                'name' => 'Mouse Logitech M170',
                'sku' => 'ITM-005',
                'category_name' => 'Electronics',
                'unit_name' => 'UNIT',
                'purchase_price' => 120000,
                'selling_price' => 150000,
                'stock' => 20,
                'minimum_stock' => 5,
            ],
        ];

        foreach ($items as $data) {
            $cat = $categories->where('name', $data['category_name'])->first() ?? $categories->first();
            $unit = $units->where('name', $data['unit_name'])->first() ?? $units->first();
            $tax = $taxes->first();

            Item::firstOrCreate(
                ['branch_id' => $branch->id, 'sku' => $data['sku']],
                [
                    'branch_id'      => $branch->id,
                    'category_id'    => $cat->id,
                    'unit_id'        => $unit->id,
                    'tax_id'         => $tax->id,
                    'sku'            => $data['sku'],
                    'name'           => $data['name'],
                    'description'    => $data['name'] . ' trial data',
                    'purchase_price' => $data['purchase_price'],
                    'selling_price'  => $data['selling_price'],
                    'stock'          => $data['stock'],
                    'minimum_stock'  => $data['minimum_stock'],
                    'is_active'      => true,
                ]
            );
        }
    }
}
