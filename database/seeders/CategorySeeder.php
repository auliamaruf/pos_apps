<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();
        if (! $branch) {
            return;
        }

        $categories = [
            ['name' => 'General',      'slug' => 'general'],
            ['name' => 'Food',         'slug' => 'food'],
            ['name' => 'Beverage',     'slug' => 'beverage'],
            ['name' => 'Electronics',  'slug' => 'electronics'],
            ['name' => 'Stationery',   'slug' => 'stationery'],
            ['name' => 'Clothing',     'slug' => 'clothing'],
        ];

        foreach ($categories as $data) {
            Category::firstOrCreate(
                ['branch_id' => $branch->id, 'slug' => $data['slug']],
                array_merge($data, ['branch_id' => $branch->id, 'is_active' => true])
            );
        }
    }
}
