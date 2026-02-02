<?php

namespace App\Services;

class CalculatorService
{
    /**
     * Calculate new debt based on operation
     */
    public function calculate(float $currentDebt, string $operation, float $value): float
    {
        return match ($operation) {
            'add' => $currentDebt + $value,
            'subtract' => max(0, $currentDebt - $value),
            'set' => $value,
            'multiply' => $currentDebt * $value,
            'divide' => $value != 0 ? $currentDebt / $value : $currentDebt,
            default => $currentDebt,
        };
    }

    /**
     * Parse calculator expression (e.g., "+500", "-200", "=1000")
     */
    public function parseExpression(float $currentDebt, string $expression): array
    {
        $expression = trim($expression);

        // Set exact value: =1000
        if (str_starts_with($expression, '=')) {
            $value = (float) substr($expression, 1);
            return [
                'operation' => 'set',
                'value' => $value,
                'result' => $value,
                'description' => "Qarz {$value} ga o'zgartirildi"
            ];
        }

        // Add: +500
        if (str_starts_with($expression, '+')) {
            $value = (float) substr($expression, 1);
            return [
                'operation' => 'add',
                'value' => $value,
                'result' => $currentDebt + $value,
                'description' => "{$value} qo'shildi"
            ];
        }

        // Subtract: -200
        if (str_starts_with($expression, '-')) {
            $value = abs((float) substr($expression, 1));
            return [
                'operation' => 'subtract',
                'value' => $value,
                'result' => max(0, $currentDebt - $value),
                'description' => "{$value} to'landi"
            ];
        }

        // Default: treat as set
        $value = (float) $expression;
        return [
            'operation' => 'set',
            'value' => $value,
            'result' => $value,
            'description' => "Qarz {$value} ga o'zgartirildi"
        ];
    }

    /**
     * Format amount with currency
     */
    public function formatAmount(float $amount): string
    {
        return number_format($amount, 0, '.', ' ') . ' so\'m';
    }

    /**
     * Validate expression
     */
    public function isValidExpression(string $expression): bool
    {
        $expression = trim($expression);

        // Check if it starts with valid operators or is a number
        if (preg_match('/^[+=\-]?\d+(\.\d+)?$/', $expression)) {
            return true;
        }

        return false;
    }
}
