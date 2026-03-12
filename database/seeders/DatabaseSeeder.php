<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Ticket;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        $admin = User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@laracrm.loc',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole($adminRole);

        Customer::factory(20)
            ->create()
            ->each(function ($customer) {
                Ticket::factory(rand(1, 5))->create([
                    'customer_id' => $customer->id,
                ]);
            });
    }
}
