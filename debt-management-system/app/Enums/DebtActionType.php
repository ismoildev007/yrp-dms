<?php

namespace App\Enums;

enum DebtActionType: string
{
    case ADDED = 'added';
    case UPDATED = 'updated';
    case PAID = 'paid';
    case SET = 'set';

    public function label(): string
    {
        return match ($this) {
            self::ADDED => 'Qarz qo\'shildi',
            self::UPDATED => 'Qarz yangilandi',
            self::PAID => 'To\'lov qilindi',
            self::SET => 'Qarz o\'zgartirildi',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::ADDED => 'danger',
            self::UPDATED => 'warning',
            self::PAID => 'success',
            self::SET => 'info',
        };
    }
}
