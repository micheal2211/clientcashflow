<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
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
     * Only Owners and Managers can manage tasks.
     */
    private function authorizeTaskManagement(): void
    {
        $role = auth()->user()?->role;

        abort_unless(
            in_array($role, ['owner', 'manager'], true),
            403,
            'You are not authorized to manage tasks.'
        );
    }

    /**
     * Find a task belonging to the current workspace.
     */
    private function findTaskForCurrentCompany(Task $task): Task
    {
        return Task::query()
            ->where('company_id', $this->currentCompanyId())
            ->findOrFail($task->id);
    }

    /**
     * Display tasks belonging to the current workspace.
     */
    public function index(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $baseQuery = Task::query()
            ->where('company_id', $companyId);

        $query = clone $baseQuery;

        $query->with('customer');

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('assigned_to', 'like', "%{$search}%")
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

        // Priority filter
        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        $tasks = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Workspace-specific statistics
        $totalTasks = (clone $baseQuery)->count();

        $pendingTasks = (clone $baseQuery)
            ->where('status', 'pending')
            ->count();

        $inProgressTasks = (clone $baseQuery)
            ->where('status', 'in_progress')
            ->count();

        $completedTasks = (clone $baseQuery)
            ->where('status', 'completed')
            ->count();

        $overdueTasks = (clone $baseQuery)
            ->whereDate('due_date', '<', now()->toDateString())
            ->where('status', '!=', 'completed')
            ->count();

        return view('tasks.index', compact(
            'tasks',
            'totalTasks',
            'pendingTasks',
            'inProgressTasks',
            'completedTasks',
            'overdueTasks'
        ));
    }

    /**
     * Show the create task form.
     */
    public function create()
    {
        $companyId = $this->currentCompanyId();

        $customers = Customer::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        return view('tasks.create', compact('customers'));
    }

    /**
     * Store a new task under the current workspace.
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
            'description' => ['nullable', 'string'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
            'status' => ['required', Rule::in(['pending', 'in_progress', 'completed'])],
            'due_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'string', 'max:255'],
        ]);

        $task = new Task;

        $task->fill($validated);
        $task->company_id = $companyId;
        $task->save();

        return redirect()
            ->route('tasks')
            ->with('success', 'Task added successfully.');
    }

    /**
     * Display a task belonging to the current workspace.
     */
    public function show(Task $task)
    {
        $task = $this->findTaskForCurrentCompany($task);

        $task->load('customer');

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the edit form.
     */
    public function edit(Task $task)
    {
        $task = $this->findTaskForCurrentCompany($task);

        $this->authorizeTaskManagement();

        $companyId = $this->currentCompanyId();

        $customers = Customer::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        return view('tasks.edit', compact(
            'task',
            'customers'
        ));
    }

    /**
     * Update a task belonging to the current workspace.
     */
    public function update(Request $request, Task $task)
    {
        $task = $this->findTaskForCurrentCompany($task);

        $this->authorizeTaskManagement();

        $companyId = $this->currentCompanyId();

        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                Rule::exists('customers', 'id')
                    ->where('company_id', $companyId),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
            'status' => ['required', Rule::in(['pending', 'in_progress', 'completed'])],
            'due_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'string', 'max:255'],
        ]);

        $task->update($validated);

        return redirect()
            ->route('tasks')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Delete a task belonging to the current workspace.
     */
    public function destroy(Task $task)
    {
        $task = $this->findTaskForCurrentCompany($task);

        $this->authorizeTaskManagement();

        $task->delete();

        return redirect()
            ->route('tasks')
            ->with('success', 'Task deleted successfully.');
    }
}
