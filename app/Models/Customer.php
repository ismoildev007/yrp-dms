<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'current_debt',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'current_debt' => 'decimal:2',
        ];
    }

    /**
     * Get the admin who created this customer
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    /**
     * Get all debt history for this customer
     */
    public function debtHistories(): HasMany
    {
        return $this->hasMany(DebtHistory::class);
    }

    /**
     * Get formatted debt amount
     */
    public function getFormattedDebtAttribute(): string
    {
        return number_format($this->current_debt, 0, '.', ' ') . ' so\'m';
    }

    /**
     * Check if customer has debt
     */
    public function hasDebt(): bool
    {
        return $this->current_debt > 0;
    }
}
