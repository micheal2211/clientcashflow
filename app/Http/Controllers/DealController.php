<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Deal;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DealController extends Controller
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
     * Only Owners and Managers can manage deals.
     */
    private function authorizeDealManagement(): void
    {
        $role = auth()->user()?->role;

        abort_unless(
            in_array($role, ['owner', 'manager'], true),
            403,
            'You are not authorized to manage deals.'
        );
    }

    /**
     * Find a deal belonging to the current workspace.
     */
    private function findDealForCurrentCompany(Deal $deal): Deal
    {
        return Deal::query()
            ->where('company_id', $this->currentCompanyId())
            ->findOrFail($deal->id);
    }

    /**
     * Display workspace deals and pipeline statistics.
     */
    public function index(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $baseQuery = Deal::query()
            ->where('company_id', $companyId);

        // Table query
        $query = clone $baseQuery;

        $query->with(['customer', 'lead']);

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('assigned_to', 'like', "%{$search}%");
            });
        }

        if ($request->filled('stage')) {
            $query->where('stage', $request->input('stage'));
        }

        $deals = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Pipeline query
        $pipelineQuery = clone $baseQuery;

        $pipelineQuery->with(['customer', 'lead']);

        if ($request->filled('search')) {
            $search = $request->input('search');

            $pipelineQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('assigned_to', 'like', "%{$search}%");
            });
        }

        if ($request->filled('stage')) {
            $pipelineQuery->where('stage', $request->input('stage'));
        }

        $pipelineDeals = $pipelineQuery
            ->latest()
            ->get();

        // Workspace-specific statistics
        $totalDeals = (clone $baseQuery)->count();

        $pipelineValue = (clone $baseQuery)
            ->whereNotIn('stage', ['won', 'lost'])
            ->sum('value');

        $wonDeals = (clone $baseQuery)
            ->where('stage', 'won')
            ->count();

        $wonValue = (clone $baseQuery)
            ->where('stage', 'won')
            ->sum('value');

        $winRate = $totalDeals > 0
            ? round(($wonDeals / $totalDeals) * 100, 1)
            : 0;

        return view('deals.index', compact(
            'deals',
            'pipelineDeals',
            'totalDeals',
            'pipelineValue',
            'wonDeals',
            'wonValue',
            'winRate'
        ));
    }

    /**
     * Show the create deal form.
     */
    public function create()
    {
        $companyId = $this->currentCompanyId();

        $customers = Customer::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        $leads = Lead::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        return view('deals.create', compact(
            'customers',
            'leads'
        ));
    }

    /**
     * Store a new deal under the current workspace.
     */
    public function store(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                Rule::exists('customers', 'id')
                    ->where('company_id', $companyId),
            ],
            'lead_id' => [
                'nullable',
                Rule::exists('leads', 'id')
                    ->where('company_id', $companyId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'value' => ['required', 'numeric', 'min:0'],
            'stage' => [
                'required',
                Rule::in([
                    'new',
                    'qualified',
                    'proposal',
                    'negotiation',
                    'won',
                    'lost',
                ]),
            ],
            'expected_close_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $deal = new Deal;

        $deal->fill($validated);
        $deal->company_id = $companyId;
        $deal->save();

        return redirect()
            ->route('deals')
            ->with('success', 'Deal added successfully.');
    }

    /**
     * Display a deal belonging to the current workspace.
     */
    public function show(Deal $deal)
    {
        $deal = $this->findDealForCurrentCompany($deal);

        $deal->load(['customer', 'lead']);

        return view('deals.show', compact('deal'));
    }

    /**
     * Show the edit form.
     */
    public function edit(Deal $deal)
    {
        $this->authorizeDealManagement();

        $companyId = $this->currentCompanyId();

        $deal = $this->findDealForCurrentCompany($deal);

        $customers = Customer::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        $leads = Lead::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        return view('deals.edit', compact(
            'deal',
            'customers',
            'leads'
        ));
    }

    /**
     * Update a deal belonging to the current workspace.
     */
    public function update(Request $request, Deal $deal)
    {
        $this->authorizeDealManagement();

        $companyId = $this->currentCompanyId();

        $deal = $this->findDealForCurrentCompany($deal);

        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                Rule::exists('customers', 'id')
                    ->where('company_id', $companyId),
            ],
            'lead_id' => [
                'nullable',
                Rule::exists('leads', 'id')
                    ->where('company_id', $companyId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'value' => ['required', 'numeric', 'min:0'],
            'stage' => [
                'required',
                Rule::in([
                    'new',
                    'qualified',
                    'proposal',
                    'negotiation',
                    'won',
                    'lost',
                ]),
            ],
            'expected_close_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $deal->update($validated);

        return redirect()
            ->route('deals')
            ->with('success', 'Deal updated successfully.');
    }

    /**
     * Delete a deal belonging to the current workspace.
     */
    public function destroy(Deal $deal)
    {
        $this->authorizeDealManagement();

        $deal = $this->findDealForCurrentCompany($deal);

        $deal->delete();

        return redirect()
            ->route('deals')
            ->with('success', 'Deal deleted successfully.');
    }
}
