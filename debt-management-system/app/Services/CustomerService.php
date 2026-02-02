<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerService
{
    /**
     * Create new customer
     */
    public function create(array $data, int $adminId): Customer
    {
        return Customer::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'current_debt' => $data['initial_debt'] ?? 0,
            'created_by' => $adminId,
        ]);
    }

    /**
     * Update customer information
     */
    public function update(Customer $customer, array $data): Customer
    {
        $customer->update([
            'name' => $data['name'] ?? $customer->name,
            'phone' => $data['phone'] ?? $customer->phone,
        ]);

        return $customer->fresh();
    }

    /**
     * Search customers by name or phone
     */
    public function search(string $query): Collection
    {
        return Customer::where('name', 'ILIKE', "%{$query}%")
            ->orWhere('phone', 'LIKE', "%{$query}%")
            ->orderBy('name')
            ->get();
    }

    /**
     * Get customers with debt
     */
    public function getWithDebt(int $perPage = 20): LengthAwarePaginator
    {
        return Customer::where('current_debt', '>', 0)
            ->orderBy('current_debt', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get all customers paginated
     */
    public function getAll(int $perPage = 20): LengthAwarePaginator
    {
        return Customer::with('creator:id,name')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Find customer by phone
     */
    public function findByPhone(string $phone): ?Customer
    {
        return Customer::where('phone', $phone)->first();
    }

    /**
     * Get total debt amount across all customers
     */
    public function getTotalDebt(): float
    {
        return Customer::sum('current_debt');
    }

    /**
     * Get customers count
     */
    public function getCount(): int
    {
        return Customer::count();
    }
}
