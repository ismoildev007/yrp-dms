<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CustomerService;
use App\Services\DebtService;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(
        private CustomerService $customerService,
        private DebtService $debtService
    ) {
    }

    /**
     * Display customers list
     */
    public function index(Request $request)
    {
        $query = $request->input('search');
        $filter = $request->input('filter', 'all');

        if ($query) {
            $results = $this->customerService->search($query);
            // Manually paginate collection
            $perPage = 15;
            $page = $request->input('page', 1);
            $customers = new \Illuminate\Pagination\LengthAwarePaginator(
                $results->forPage($page, $perPage),
                $results->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } elseif ($filter === 'with_debt') {
            $customers = $this->customerService->getWithDebt(15);
        } else {
            $customers = $this->customerService->getAll(15);
        }

        return view('customers.index', compact('customers', 'query', 'filter'));
    }

    /**
     * Show customer detail
     */
    public function show(Customer $customer)
    {
        $history = $this->debtService->getHistory($customer);
        $statistics = $this->debtService->getStatistics($customer);

        return view('customers.show', compact('customer', 'history', 'statistics'));
    }

    /**
     * Store new customer
     */
    public function store(StoreCustomerRequest $request)
    {
        $customer = $this->customerService->create(
            $request->validated(),
            auth()->id()
        );

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Mijoz muvaffaqiyatli qo\'shildi');
    }

    /**
     * Update customer
     */
    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $this->customerService->update($customer, $request->validated());

        return back()->with('success', 'Ma\'lumotlar yangilandi');
    }

    /**
     * Delete customer (soft delete)
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Mijoz o\'chirildi');
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Show edit form
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }
}
