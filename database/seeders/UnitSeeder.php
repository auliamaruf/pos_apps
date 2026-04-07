<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();
        if (! $branch) {
            return;
        }

        $units = [
            ['name' => 'Piece',     'short_name' => 'pcs'],
            ['name' => 'Kilogram',  'short_name' => 'kg'],
            ['name' => 'Gram',      'short_name' => 'g'],
            ['name' => 'Liter',     'short_name' => 'L'],
            ['name' => 'Milliliter','short_name' => 'mL'],
            ['name' => 'Box',       'short_name' => 'box'],
            ['name' => 'Dozen',     'short_name' => 'dz'],
            ['name' => 'Meter',     'short_name' => 'm'],
        ];

        foreach ($units as $data) {
            Unit::firstOrCreate(
                ['branch_id' => $branch->id, 'short_name' => $data['short_name']],
                array_merge($data, ['branch_id' => $branch->id])
            );
        }
    }
}
