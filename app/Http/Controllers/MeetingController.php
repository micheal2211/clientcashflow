<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MeetingController extends Controller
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
     * Only Owners and Managers can manage meetings.
     */
    private function authorizeMeetingManagement(): void
    {
        $role = auth()->user()?->role;

        abort_unless(
            in_array($role, ['owner', 'manager'], true),
            403,
            'You are not authorized to manage meetings.'
        );
    }

    /**
     * Find a meeting belonging to the current workspace.
     */
    private function findMeetingForCurrentCompany(Meeting $meeting): Meeting
    {
        return Meeting::query()
            ->where('company_id', $this->currentCompanyId())
            ->findOrFail($meeting->id);
    }

    /**
     * Display meetings belonging to the current workspace.
     */
    public function index(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $baseQuery = Meeting::query()
            ->where('company_id', $companyId);

        $query = clone $baseQuery;

        $query->with('customer');

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('assigned_to', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('company', 'like', "%{$search}%");
                    });
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $meetings = $query
            ->orderBy('start_at')
            ->paginate(10)
            ->withQueryString();

        // Workspace-specific statistics
        $totalMeetings = (clone $baseQuery)->count();

        $scheduledMeetings = (clone $baseQuery)
            ->where('status', 'scheduled')
            ->count();

        $completedMeetings = (clone $baseQuery)
            ->where('status', 'completed')
            ->count();

        $cancelledMeetings = (clone $baseQuery)
            ->where('status', 'cancelled')
            ->count();

        $upcomingMeetings = (clone $baseQuery)
            ->where('status', 'scheduled')
            ->where('start_at', '>=', now())
            ->count();

        return view('meetings.index', compact(
            'meetings',
            'totalMeetings',
            'scheduledMeetings',
            'completedMeetings',
            'cancelledMeetings',
            'upcomingMeetings'
        ));
    }

    /**
     * Show the create meeting form.
     */
    public function create()
    {
        $companyId = $this->currentCompanyId();

        $customers = Customer::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        return view('meetings.create', compact('customers'));
    }

    /**
     * Store a new meeting under the current workspace.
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
            'title' => ['required', 'string', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'type' => [
                'required',
                Rule::in(['call', 'online', 'in_person']),
            ],
            'status' => [
                'required',
                Rule::in(['scheduled', 'completed', 'cancelled']),
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'assigned_to' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $meeting = new Meeting;

        $meeting->fill($validated);
        $meeting->company_id = $companyId;
        $meeting->save();

        return redirect()
            ->route('meetings')
            ->with('success', 'Meeting added successfully.');
    }

    /**
     * Display a meeting belonging to the current workspace.
     */
    public function show(Meeting $meeting)
    {
        $meeting = $this->findMeetingForCurrentCompany($meeting);

        $meeting->load('customer');

        return view('meetings.show', compact('meeting'));
    }

    /**
     * Show the edit meeting form.
     */
    public function edit(Meeting $meeting)
    {
        $meeting = $this->findMeetingForCurrentCompany($meeting);

        $this->authorizeMeetingManagement();

        $companyId = $this->currentCompanyId();

        $customers = Customer::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        return view('meetings.edit', compact(
            'meeting',
            'customers'
        ));
    }

    /**
     * Update a meeting belonging to the current workspace.
     */
    public function update(Request $request, Meeting $meeting)
    {
        $meeting = $this->findMeetingForCurrentCompany($meeting);

        $this->authorizeMeetingManagement();

        $companyId = $this->currentCompanyId();

        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                Rule::exists('customers', 'id')
                    ->where('company_id', $companyId),
            ],
            'title' => ['required', 'string', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'type' => [
                'required',
                Rule::in(['call', 'online', 'in_person']),
            ],
            'status' => [
                'required',
                Rule::in(['scheduled', 'completed', 'cancelled']),
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'assigned_to' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $meeting->update($validated);

        return redirect()
            ->route('meetings')
            ->with('success', 'Meeting updated successfully.');
    }

    /**
     * Delete a meeting belonging to the current workspace.
     */
    public function destroy(Meeting $meeting)
    {
        $meeting = $this->findMeetingForCurrentCompany($meeting);

        $this->authorizeMeetingManagement();

        $meeting->delete();

        return redirect()
            ->route('meetings')
            ->with('success', 'Meeting deleted successfully.');
    }
}
