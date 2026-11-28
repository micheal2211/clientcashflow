<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\Task;

class ReportController extends Controller
{
    /**
     * Display reports for the current workspace.
     */
    public function index()
    {
        // Only Owners and Managers can access reports.
        $user = auth()->user();

        abort_unless(
            $user && in_array($user->role, ['owner', 'manager'], true),
            403,
            'You are not authorized to access reports.'
        );

        // Get the authenticated user's workspace.
        $companyId = $user->company_id;

        abort_unless(
            $companyId,
            403,
            'Your account is not assigned to a workspace.'
        );

        /*
        |--------------------------------------------------------------------------
        | Workspace Queries
        |--------------------------------------------------------------------------
        */

        $customerQuery = Customer::query()
            ->where('company_id', $companyId);

        $leadQuery = Lead::query()
            ->where('company_id', $companyId);

        $dealQuery = Deal::query()
            ->where('company_id', $companyId);

        $taskQuery = Task::query()
            ->where('company_id', $companyId);

        $meetingQuery = Meeting::query()
            ->where('company_id', $companyId);

        /*
        |--------------------------------------------------------------------------
        | Customer Reports
        |--------------------------------------------------------------------------
        */

        $totalCustomers = (clone $customerQuery)->count();

        $activeCustomers = (clone $customerQuery)
            ->where('status', 'active')
            ->count();

        $inactiveCustomers = (clone $customerQuery)
            ->where('status', 'inactive')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Lead Reports
        |--------------------------------------------------------------------------
        */

        $totalLeads = (clone $leadQuery)->count();

        $newLeads = (clone $leadQuery)
            ->where('status', 'new')
            ->count();

        $contactedLeads = (clone $leadQuery)
            ->where('status', 'contacted')
            ->count();

        $qualifiedLeads = (clone $leadQuery)
            ->where('status', 'qualified')
            ->count();

        $convertedLeads = (clone $leadQuery)
            ->where('status', 'converted')
            ->count();

        $lostLeads = (clone $leadQuery)
            ->where('status', 'lost')
            ->count();

        $leadConversionRate = $totalLeads > 0
            ? round(($convertedLeads / $totalLeads) * 100, 1)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Deal Reports
        |--------------------------------------------------------------------------
        */

        $totalDeals = (clone $dealQuery)->count();

        $totalDealValue = (clone $dealQuery)->sum('value');

        $pipelineValue = (clone $dealQuery)
            ->whereNotIn('stage', ['won', 'lost'])
            ->sum('value');

        $wonValue = (clone $dealQuery)
            ->where('stage', 'won')
            ->sum('value');

        $lostValue = (clone $dealQuery)
            ->where('stage', 'lost')
            ->sum('value');

        $wonDeals = (clone $dealQuery)
            ->where('stage', 'won')
            ->count();

        $lostDeals = (clone $dealQuery)
            ->where('stage', 'lost')
            ->count();

        $dealWinRate = $totalDeals > 0
            ? round(($wonDeals / $totalDeals) * 100, 1)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Deal Stage Breakdown
        |--------------------------------------------------------------------------
        */

        $dealStages = [
            'new',
            'qualified',
            'proposal',
            'negotiation',
            'won',
            'lost',
        ];

        $dealStageReports = [];

        foreach ($dealStages as $stage) {
            $dealStageReports[$stage] = [
                'count' => (clone $dealQuery)
                    ->where('stage', $stage)
                    ->count(),

                'value' => (clone $dealQuery)
                    ->where('stage', $stage)
                    ->sum('value'),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Task Reports
        |--------------------------------------------------------------------------
        */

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

        $taskCompletionRate = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100, 1)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Meeting Reports
        |--------------------------------------------------------------------------
        */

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
        | Recent Data
        |--------------------------------------------------------------------------
        */

        $recentDeals = Deal::query()
            ->where('company_id', $companyId)
            ->with('customer')
            ->latest()
            ->take(10)
            ->get();

        $recentLeads = Lead::query()
            ->where('company_id', $companyId)
            ->with('customer')
            ->latest()
            ->take(10)
            ->get();

        $recentMeetings = Meeting::query()
            ->where('company_id', $companyId)
            ->with('customer')
            ->orderBy('start_at', 'desc')
            ->take(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Reports View
        |--------------------------------------------------------------------------
        */

        return view('reports.index', compact(
            'totalCustomers',
            'activeCustomers',
            'inactiveCustomers',

            'totalLeads',
            'newLeads',
            'contactedLeads',
            'qualifiedLeads',
            'convertedLeads',
            'lostLeads',
            'leadConversionRate',

            'totalDeals',
            'totalDealValue',
            'pipelineValue',
            'wonValue',
            'lostValue',
            'wonDeals',
            'lostDeals',
            'dealWinRate',
            'dealStageReports',

            'totalTasks',
            'pendingTasks',
            'inProgressTasks',
            'completedTasks',
            'overdueTasks',
            'taskCompletionRate',

            'totalMeetings',
            'scheduledMeetings',
            'completedMeetings',
            'cancelledMeetings',

            'recentDeals',
            'recentLeads',
            'recentMeetings'
        ));
    }
}
