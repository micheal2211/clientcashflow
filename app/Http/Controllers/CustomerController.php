<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Get the authenticated user's workspace ID.
     */
    private function currentCompanyId(): int
    {
        $companyId = auth()->user()?->company_id;

        abort_unless(
            $companyId,
            403,
            'Your account is not assigned to a workspace.'
        );

        return (int) $companyId;
    }

    /**
     * Retrieve a customer belonging to the current workspace only.
     */
    private function findCustomerForCurrentCompany(Customer $customer): Customer
    {
        return Customer::query()
            ->where('company_id', $this->currentCompanyId())
            ->findOrFail($customer->id);
    }

    /**
     * Display customers belonging to the current workspace.
     */
    public function index(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $baseQuery = Customer::query()
            ->where('company_id', $companyId);

        $query = clone $baseQuery;

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $customers = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalCustomers = (clone $baseQuery)->count();

        $activeCustomers = (clone $baseQuery)
            ->where('status', 'active')
            ->count();

        $newCustomers = (clone $baseQuery)
            ->whereBetween('created_at', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ])
            ->count();

        $inactiveCustomers = (clone $baseQuery)
            ->where('status', 'inactive')
            ->count();

        return view('customers.index', compact(
            'customers',
            'totalCustomers',
            'activeCustomers',
            'newCustomers',
            'inactiveCustomers'
        ));
    }

    /**
     * Show the create form.
     */
    public function create()
    {
        $this->currentCompanyId();

        return view('customers.create');
    }

    /**
     * Save a customer under the current workspace.
     */
    public function store(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:customers,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive,pending'],
            'notes' => ['nullable', 'string'],
        ]);

        $customer = new Customer;

        $customer->fill($validated);
        $customer->company_id = $companyId;
        $customer->save();

        return redirect()
            ->route('customers')
            ->with('success', 'Customer added successfully.');
    }

    /**
     * Display one customer from the current workspace.
     */
    public function show(Customer $customer)
    {
        $customer = $this->findCustomerForCurrentCompany($customer);

        return view('customers.show', compact('customer'));
    }

    /**
     * Show the edit form.
     */
    public function edit(Customer $customer)
    {
        $customer = $this->findCustomerForCurrentCompany($customer);

        return view('customers.edit', compact('customer'));
    }

    /**
     * Update a customer belonging to the current workspace.
     */
    public function update(Request $request, Customer $customer)
    {
        $customer = $this->findCustomerForCurrentCompany($customer);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:customers,email,'.$customer->id,
            ],
            'phone' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive,pending'],
            'notes' => ['nullable', 'string'],
        ]);

        $customer->update($validated);

        return redirect()
            ->route('customers')
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Delete a customer belonging to the current workspace.
     */
    public function destroy(Customer $customer)
    {
        $customer = $this->findCustomerForCurrentCompany($customer);

        $customer->delete();

        return redirect()
            ->route('customers')
            ->with('success', 'Customer deleted successfully.');
    }
}
