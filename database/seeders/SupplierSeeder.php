<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();
        if (! $branch) return;

        $suppliers = [
            [
                'name' => 'PT. Sarana Makmur',
                'contact_person' => 'Budi Santoso',
                'phone' => '081234567890',
                'email' => 'sarana@makmur.com',
                'address' => 'Jl. Industri No. 1, Jakarta',
            ],
            [
                'name' => 'CV. Indo Berkah',
                'contact_person' => 'Dewi Lestari',
                'phone' => '082345678901',
                'email' => 'berkah@indo.com',
                'address' => 'Jl. Dagang No. 45, Bekasi',
            ],
            [
                'name' => 'Global Logistics Indonesia',
                'contact_person' => 'Ahmad Fauzi',
                'phone' => '083456789012',
                'email' => 'logistics@global.id',
                'address' => 'Kawasan Industri MM2100, Cibitung',
            ],
        ];

        foreach ($suppliers as $data) {
            Supplier::firstOrCreate(
                ['branch_id' => $branch->id, 'name' => $data['name']],
                array_merge($data, ['branch_id' => $branch->id, 'is_active' => true])
            );
        }
    }
}
