<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeadController extends Controller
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
     * Only Owners and Managers can manage leads.
     */
    private function authorizeLeadManagement(): void
    {
        $role = auth()->user()?->role;

        abort_unless(
            in_array($role, ['owner', 'manager'], true),
            403,
            'You are not authorized to manage leads.'
        );
    }

    /**
     * Find a lead belonging to the current workspace.
     */
    private function findLeadForCurrentCompany(Lead $lead): Lead
    {
        return Lead::query()
            ->where('company_id', $this->currentCompanyId())
            ->findOrFail($lead->id);
    }

    /**
     * Display leads belonging to the current workspace.
     */
    public function index(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $baseQuery = Lead::query()
            ->where('company_id', $companyId);

        $query = clone $baseQuery;

        $query->with('customer');

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $leads = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Workspace-specific statistics
        $totalLeads = (clone $baseQuery)->count();

        $newLeads = (clone $baseQuery)
            ->where('status', 'new')
            ->count();

        $qualifiedLeads = (clone $baseQuery)
            ->where('status', 'qualified')
            ->count();

        $convertedLeads = (clone $baseQuery)
            ->where('status', 'converted')
            ->count();

        $pipelineValue = (clone $baseQuery)
            ->whereNotIn('status', ['converted', 'lost'])
            ->sum('value');

        return view('leads.index', compact(
            'leads',
            'totalLeads',
            'newLeads',
            'qualifiedLeads',
            'convertedLeads',
            'pipelineValue'
        ));
    }

    /**
     * Show the create lead form.
     */
    public function create()
    {
        $companyId = $this->currentCompanyId();

        $customers = Customer::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        return view('leads.create', compact('customers'));
    }

    /**
     * Store a new lead under the current workspace.
     */
    public function store(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                Rule::exists('customers', 'id')
                    ->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'value' => ['required', 'numeric', 'min:0'],
            'source' => ['nullable', 'string', 'max:255'],
            'status' => [
                'required',
                Rule::in(['new', 'contacted', 'qualified', 'converted', 'lost']),
            ],
            'notes' => ['nullable', 'string'],
        ]);

        $lead = new Lead;

        $lead->fill($validated);
        $lead->company_id = $companyId;
        $lead->save();

        return redirect()
            ->route('leads')
            ->with('success', 'Lead added successfully.');
    }

    /**
     * Display a lead belonging to the current workspace.
     */
    public function show(Lead $lead)
    {
        $lead = $this->findLeadForCurrentCompany($lead);

        $lead->load('customer');

        return view('leads.show', compact('lead'));
    }

    /**
     * Show the edit form.
     */
    public function edit(Lead $lead)
    {
        $this->authorizeLeadManagement();

        $companyId = $this->currentCompanyId();

        $lead = $this->findLeadForCurrentCompany($lead);

        $customers = Customer::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        return view('leads.edit', compact('lead', 'customers'));
    }

    /**
     * Update a lead belonging to the current workspace.
     */
    public function update(Request $request, Lead $lead)
    {
        $this->authorizeLeadManagement();

        $companyId = $this->currentCompanyId();

        $lead = $this->findLeadForCurrentCompany($lead);

        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                Rule::exists('customers', 'id')
                    ->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'value' => ['required', 'numeric', 'min:0'],
            'source' => ['nullable', 'string', 'max:255'],
            'status' => [
                'required',
                Rule::in(['new', 'contacted', 'qualified', 'converted', 'lost']),
            ],
            'notes' => ['nullable', 'string'],
        ]);

        $lead->update($validated);

        return redirect()
            ->route('leads')
            ->with('success', 'Lead updated successfully.');
    }

    /**
     * Delete a lead belonging to the current workspace.
     */
    public function destroy(Lead $lead)
    {
        $this->authorizeLeadManagement();

        $lead = $this->findLeadForCurrentCompany($lead);

        $lead->delete();

        return redirect()
            ->route('leads')
            ->with('success', 'Lead deleted successfully.');
    }
}
