<?php

namespace App\Repositories;

use App\Models\CustomerService;
use Illuminate\Support\Collection;

class CustomerServiceRepository
{
    public function create(array $data): CustomerService
    {
        return CustomerService::create($data);
    }

    public function getByUserId(int $userId): Collection
    {
        return CustomerService::where('user_id', $userId)
            ->orderBy('created_at')
            ->get();
    }
}
