<?php

namespace App\Services;

use App\Models\Customer;
use App\Repositories\CustomerRepository;

class CustomerService
{
    public function __construct(
        protected CustomerRepository $customerRepository,
    ) {
    }

    public function firstOrCreate(array $data): Customer
    {
        return $this->customerRepository->firstOrCreate($data);
    }

    public function findByPhone(string $phone): ?Customer
    {
        return Customer::where('phone', $phone)->first();
    }
}
