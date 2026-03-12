<?php

namespace App\Repositories;

use App\Models\Customer;

class CustomerRepository
{
    public function firstOrCreate(array $data): Customer
    {
        return Customer::firstOrCreate(
            ['phone' => $data['phone']],
            ['name' => $data['name'], 'email' => $data['email'] ?? null]
        );
    }
}
