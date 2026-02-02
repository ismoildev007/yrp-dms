<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\DebtHistory;
use App\Enums\DebtActionType;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class DebtService
{
    /**
     * Add debt to existing amount
     */
    public function addDebt(Customer $customer, float $amount, int $adminId, ?string $description = null): DebtHistory
    {
        return DB::transaction(function () use ($customer, $amount, $adminId, $description) {
            $previousAmount = $customer->current_debt;
            $newAmount = $previousAmount + $amount;

            // Update customer debt
            $customer->update(['current_debt' => $newAmount]);

            // Log history
            return DebtHistory::create([
                'customer_id' => $customer->id,
                'previous_amount' => $previousAmount,
                'new_amount' => $newAmount,
                'change_amount' => $amount,
                'action_type' => DebtActionType::ADDED,
                'description' => $description,
                'changed_by' => $adminId,
            ]);
        });
    }

    /**
     * Set debt to exact amount (overwrite)
     */
    public function setDebt(Customer $customer, float $amount, int $adminId, ?string $description = null): DebtHistory
    {
        return DB::transaction(function () use ($customer, $amount, $adminId, $description) {
            $previousAmount = $customer->current_debt;
            $changeAmount = $amount - $previousAmount;

            // Update customer debt
            $customer->update(['current_debt' => $amount]);

            // Log history
            return DebtHistory::create([
                'customer_id' => $customer->id,
                'previous_amount' => $previousAmount,
                'new_amount' => $amount,
                'change_amount' => $changeAmount,
                'action_type' => DebtActionType::SET,
                'description' => $description,
                'changed_by' => $adminId,
            ]);
        });
    }

    /**
     * Record payment (reduce debt)
     */
    public function recordPayment(Customer $customer, float $amount, int $adminId, ?string $description = null): DebtHistory
    {
        return DB::transaction(function () use ($customer, $amount, $adminId, $description) {
            $previousAmount = $customer->current_debt;
            $newAmount = max(0, $previousAmount - $amount);

            // Update customer debt
            $customer->update(['current_debt' => $newAmount]);

            // Log history
            return DebtHistory::create([
                'customer_id' => $customer->id,
                'previous_amount' => $previousAmount,
                'new_amount' => $newAmount,
                'change_amount' => -$amount,
                'action_type' => DebtActionType::PAID,
                'description' => $description,
                'changed_by' => $adminId,
            ]);
        });
    }

    /**
     * Get customer debt history with pagination
     */
    public function getHistory(Customer $customer, int $perPage = 20): LengthAwarePaginator
    {
        return DebtHistory::where('customer_id', $customer->id)
            ->with('admin:id,name')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Calculate debt statistics
     */
    public function getStatistics(Customer $customer): array
    {
        $histories = DebtHistory::where('customer_id', $customer->id)->get();

        return [
            'total_added' => $histories->where('action_type', DebtActionType::ADDED)->sum('change_amount'),
            'total_paid' => abs($histories->where('action_type', DebtActionType::PAID)->sum('change_amount')),
            'total_transactions' => $histories->count(),
            'last_transaction' => $histories->first()?->created_at,
        ];
    }
}
