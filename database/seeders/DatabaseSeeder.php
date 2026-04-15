<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Roles
        $adminRole = \App\Models\Role::create(['name' => 'admin']);
        $customerRole = \App\Models\Role::create(['name' => 'customer']);
        $workerRole = \App\Models\Role::create(['name' => 'worker']);

        // 2. Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@daraz.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role_id' => $adminRole->id,
        ]);

        // 3. Categories
        $electronics = \App\Models\Category::create(['name' => 'Electronics']);
        $fans = \App\Models\Category::create(['name' => 'Fans', 'parent_id' => $electronics->id]);
        $bulbs = \App\Models\Category::create(['name' => 'Bulbs', 'parent_id' => $electronics->id]);

        $electricianServices = \App\Models\Category::create(['name' => 'Electrician Services']);

        // 4. Products
        \App\Models\Product::create([
            'name' => 'LED Bulb 12W',
            'category_id' => $bulbs->id,
            'price' => 5.99,
            'stock_quantity' => 100,
            'description' => 'Energy saving LED bulb.',
        ]);

        \App\Models\Product::create([
            'name' => 'Ceiling Fan Premium',
            'category_id' => $fans->id,
            'price' => 45.00,
            'stock_quantity' => 20,
            'description' => 'High speed ceiling fan.',
        ]);

        // 5. Workers
        $workerUser = User::create([
            'name' => 'John Electrician',
            'email' => 'john@electrician.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role_id' => $workerRole->id,
        ]);

        \App\Models\Worker::create([
            'user_id' => $workerUser->id,
            'skills' => ['wiring', 'repairing'],
            'hourly_rate' => 20.00,
            'location' => 'New York, USA',
            'availability_status' => 'available',
        ]);
    }
}
