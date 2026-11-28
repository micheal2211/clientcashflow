<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        // Get the authenticated user's workspace.
        $companyId = auth()->user()?->company_id;

        abort_unless(
            $companyId,
            403,
            'Your account is not assigned to a workspace.'
        );

        /*
        |--------------------------------------------------------------------------
        | Customer Statistics
        |--------------------------------------------------------------------------
        */

        $customerQuery = Customer::query()
            ->where('company_id', $companyId);

        $totalCustomers = (clone $customerQuery)->count();

        $activeCustomers = (clone $customerQuery)
            ->where('status', 'active')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Lead Statistics
        |--------------------------------------------------------------------------
        */

        $leadQuery = Lead::query()
            ->where('company_id', $companyId);

        $totalLeads = (clone $leadQuery)->count();

        $newLeads = (clone $leadQuery)
            ->where('status', 'new')
            ->count();

        $qualifiedLeads = (clone $leadQuery)
            ->where('status', 'qualified')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Deal Statistics
        |--------------------------------------------------------------------------
        */

        $dealQuery = Deal::query()
            ->where('company_id', $companyId);

        $totalDeals = (clone $dealQuery)->count();

        $pipelineValue = (clone $dealQuery)
            ->whereNotIn('stage', ['won', 'lost'])
            ->sum('value');

        $wonValue = (clone $dealQuery)
            ->where('stage', 'won')
            ->sum('value');

        $wonDeals = (clone $dealQuery)
            ->where('stage', 'won')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Task Statistics
        |--------------------------------------------------------------------------
        */

        $taskQuery = Task::query()
            ->where('company_id', $companyId);

        $totalTasks = (clone $taskQuery)->count();

        $pendingTasks = (clone $taskQuery)
            ->where('status', 'pending')
            ->count();

        $inProgressTasks = (clone $taskQuery)
            ->where('status', 'in_progress')
            ->count();

        $completedTasks = (clone $taskQuery)
            ->where('status', 'completed')
            ->count();

        $overdueTasks = (clone $taskQuery)
            ->whereDate('due_date', '<', now()->toDateString())
            ->where('status', '!=', 'completed')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Meeting Statistics
        |--------------------------------------------------------------------------
        */

        $meetingQuery = Meeting::query()
            ->where('company_id', $companyId);

        $totalMeetings = (clone $meetingQuery)->count();

        $scheduledMeetings = (clone $meetingQuery)
            ->where('status', 'scheduled')
            ->count();

        $completedMeetings = (clone $meetingQuery)
            ->where('status', 'completed')
            ->count();

        $cancelledMeetings = (clone $meetingQuery)
            ->where('status', 'cancelled')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Upcoming Meetings
        |--------------------------------------------------------------------------
        */

        $upcomingMeetings = Meeting::query()
            ->where('company_id', $companyId)
            ->with('customer')
            ->where('status', 'scheduled')
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Recent Customers
        |--------------------------------------------------------------------------
        */

        $recentCustomers = Customer::query()
            ->where('company_id', $companyId)
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Recent Deals
        |--------------------------------------------------------------------------
        */

        $recentDeals = Deal::query()
            ->where('company_id', $companyId)
            ->with('customer')
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Upcoming Tasks
        |--------------------------------------------------------------------------
        */

        $upcomingTasks = Task::query()
            ->where('company_id', $companyId)
            ->with('customer')
            ->where('status', '!=', 'completed')
            ->whereNotNull('due_date')
            ->whereDate(
                'due_date',
                '>=',
                now()->toDateString()
            )
            ->orderBy('due_date')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Dashboard View
        |--------------------------------------------------------------------------
        */

        return view('dashboard', compact(
            'totalCustomers',
            'activeCustomers',

            'totalLeads',
            'newLeads',
            'qualifiedLeads',

            'totalDeals',
            'pipelineValue',
            'wonValue',
            'wonDeals',

            'totalTasks',
            'pendingTasks',
            'inProgressTasks',
            'completedTasks',
            'overdueTasks',
            'upcomingTasks',

            'totalMeetings',
            'scheduledMeetings',
            'completedMeetings',
            'cancelledMeetings',
            'upcomingMeetings',

            'recentCustomers',
            'recentDeals'
        ));
    }
}
