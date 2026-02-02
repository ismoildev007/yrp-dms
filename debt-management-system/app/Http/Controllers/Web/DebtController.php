<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\DebtService;
use App\Services\CalculatorService;
use App\Http\Requests\AddDebtRequest;
use App\Http\Requests\UpdateDebtRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

class DebtController extends Controller
{
    public function __construct(
        private DebtService $debtService,
        private CalculatorService $calculatorService
    ) {
    }

    /**
     * Add debt to customer
     */
    public function add(AddDebtRequest $request, Customer $customer)
    {
        $this->debtService->addDebt(
            $customer,
            $request->input('amount'),
            auth()->id(),
            $request->input('description')
        );

        return back()->with('success', 'Qarz qo\'shildi');
    }

    /**
     * Update debt using calculator
     */
    public function update(UpdateDebtRequest $request, Customer $customer)
    {
        $expression = $request->input('expression');
        $calculation = $this->calculatorService->parseExpression(
            (float) $customer->current_debt,
            $expression
        );

        $this->debtService->setDebt(
            $customer,
            $calculation['result'],
            auth()->id(),
            $request->input('description') ?? $calculation['description']
        );

        return back()->with('success', 'Qarz yangilandi');
    }

    /**
     * Record payment
     */
    public function payment(Request $request, Customer $customer)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        $this->debtService->recordPayment(
            $customer,
            $request->input('amount'),
            auth()->id(),
            $request->input('description')
        );

        return back()->with('success', 'To\'lov qabul qilindi');
    }

    /**
     * Calculate preview (AJAX)
     */
    public function calculatePreview(Request $request, Customer $customer)
    {
        $expression = $request->input('expression');
        $calculation = $this->calculatorService->parseExpression(
            (float) $customer->current_debt,
            $expression
        );

        return response()->json($calculation);
    }
}
