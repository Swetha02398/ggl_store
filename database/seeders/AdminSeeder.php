<?php

namespace Database\Seeders;

use App\Models\Admin\Admin;
use App\Models\Admin\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Administrator',
                'slug' => 'super_admin',
                'description' => 'Full control over all store settings, catalogs, staff, and financial data.',
            ],
            [
                'name' => 'Store Manager',
                'slug' => 'manager',
                'description' => 'Manages catalog, inventory, order processing, and promotions.',
            ],
            [
                'name' => 'Store Staff',
                'slug' => 'staff',
                'description' => 'Assists with order fulfillment, tracking updates, and customer enquiries.',
            ],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(['slug' => $roleData['slug']], $roleData);
        }

        $superAdminRole = Role::where('slug', 'super_admin')->first();

        // Seed Super Admin
        Admin::updateOrCreate(
            ['email' => 'admin@gglproducts.com'],
            [
                'name' => 'GGL Super Admin',
                'password' => Hash::make('Admin@GGL2026'),
                'role_id' => $superAdminRole->id,
                'status' => 'active',
            ]
        );
    }
}
