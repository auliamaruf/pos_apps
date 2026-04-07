<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();
        if (! $branch) return;

        $customers = [
            [
                'name' => 'Budi Sudarsono',
                'phone' => '081231231234',
                'email' => 'budi@gmail.com',
                'address' => 'Jl. Mawar No. 5, Jakarta',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'phone' => '082121212121',
                'email' => 'siti@gmail.com',
                'address' => 'Jl. Melati No. 12, Bandung',
            ],
            [
                'name' => 'Joko Widodo',
                'phone' => '083131313131',
                'email' => 'joko@gmail.com',
                'address' => 'Solo Balapan, Jawa Tengah',
            ],
        ];

        foreach ($customers as $data) {
            Customer::firstOrCreate(
                ['branch_id' => $branch->id, 'name' => $data['name']],
                array_merge($data, ['branch_id' => $branch->id, 'is_active' => true])
            );
        }
    }
}
