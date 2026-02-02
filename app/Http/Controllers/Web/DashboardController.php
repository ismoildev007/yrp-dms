<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CustomerService;
use App\Services\DebtService;
use App\Models\DebtHistory;

class DashboardController extends Controller
{
    public function __construct(
        private CustomerService $customerService,
        private DebtService $debtService
    ) {
    }

    /**
     * Display dashboard
     */
    public function index()
    {
        $totalCustomers = $this->customerService->getCount();
        $totalDebt = $this->customerService->getTotalDebt();

        $recentTransactions = DebtHistory::with(['customer:id,name', 'admin:id,name'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $topDebtors = $this->customerService->getWithDebt(5);

        return view('dashboard', compact(
            'totalCustomers',
            'totalDebt',
            'recentTransactions',
            'topDebtors'
        ));
    }
}
