<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\PaymentMethod;
use App\Models\Tax;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $this->call(RolesAndPermissionsSeeder::class);

        // Create default branch
        $branch = Branch::firstOrCreate(
            ['name' => 'Main Branch'],
            ['address' => 'Jl. Utama No. 1', 'phone' => '08123456789']
        );

        // Create super admin user
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@pos.com'],
            [
                'name'      => 'Super Admin',
                'password'  => Hash::make('password'),
                'branch_id' => $branch->id,
            ]
        );
        $superAdmin->assignRole('super_admin');

        // Seed master data for the branch
        $this->call([
            CategorySeeder::class,
            UnitSeeder::class,
            TaxSeeder::class,
            PaymentMethodSeeder::class,
            SupplierSeeder::class,
            CustomerSeeder::class,
            ItemSeeder::class,
            TrialDataSeeder::class,
        ]);
    }
}
