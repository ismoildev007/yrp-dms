<?php

namespace App\Models;

use App\Enums\DebtActionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DebtHistory extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'previous_amount',
        'new_amount',
        'change_amount',
        'action_type',
        'description',
        'changed_by',
    ];

    protected function casts(): array
    {
        return [
            'previous_amount' => 'decimal:2',
            'new_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
            'action_type' => DebtActionType::class,
            'created_at' => 'datetime',
        ];
    }

    /**
     * Get the customer this history belongs to
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the admin who made this change
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'changed_by');
    }

    /**
     * Get formatted change amount with sign
     */
    public function getFormattedChangeAttribute(): string
    {
        $sign = $this->change_amount >= 0 ? '+' : '';
        return $sign . number_format($this->change_amount, 0, '.', ' ') . ' so\'m';
    }

    /**
     * Check if this was a payment
     */
    public function isPayment(): bool
    {
        return $this->action_type === DebtActionType::PAID;
    }
}
