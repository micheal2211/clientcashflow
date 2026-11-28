@extends('layouts.app')

@section('content')

<div style="padding:30px;">

    {{-- Header --}}
    <div style="margin-bottom:30px;">

        <h1 style="font-size:30px; font-weight:700; margin:0;">
            Reports & Analytics
        </h1>

        <p style="color:#6b7280; margin-top:6px;">
            Monitor your CRM performance and business activity.
        </p>

    </div>


    {{-- Top Statistics --}}
    <div style="
        display:grid;
        grid-template-columns:repeat(4, 1fr);
        gap:18px;
        margin-bottom:25px;
    ">

        {{-- Customers --}}
        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="color:#6b7280; font-size:14px;">
                Customers
            </div>

            <div style="font-size:30px; font-weight:700; margin-top:8px;">
                {{ $totalCustomers }}
            </div>

            <div style="font-size:13px; color:#16a34a; margin-top:8px;">
                {{ $activeCustomers }} active
            </div>

        </div>


        {{-- Leads --}}
        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="color:#6b7280; font-size:14px;">
                Leads
            </div>

            <div style="font-size:30px; font-weight:700; margin-top:8px;">
                {{ $totalLeads }}
            </div>

            <div style="font-size:13px; color:#2563eb; margin-top:8px;">
                {{ $leadConversionRate }}% conversion
            </div>

        </div>


        {{-- Deals --}}
        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="color:#6b7280; font-size:14px;">
                Deals
            </div>

            <div style="font-size:30px; font-weight:700; margin-top:8px;">
                {{ $totalDeals }}
            </div>

            <div style="font-size:13px; color:#16a34a; margin-top:8px;">
                {{ $dealWinRate }}% win rate
            </div>

        </div>


        {{-- Tasks --}}
        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="color:#6b7280; font-size:14px;">
                Tasks
            </div>

            <div style="font-size:30px; font-weight:700; margin-top:8px;">
                {{ $totalTasks }}
            </div>

            <div style="font-size:13px; color:#16a34a; margin-top:8px;">
                {{ $taskCompletionRate }}% completed
            </div>

        </div>

    </div>


    {{-- Sales Overview --}}
    <div style="
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:20px;
        margin-bottom:25px;
    ">

        {{-- Sales --}}
        <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <h2 style="font-size:19px; font-weight:700; margin:0 0 20px;">
                Sales Overview
            </h2>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">

                <div style="background:#f9fafb; padding:18px; border-radius:10px;">
                    <div style="font-size:13px; color:#6b7280;">
                        Total Deal Value
                    </div>

                    <div style="font-size:21px; font-weight:700; margin-top:6px;">
                        ₦{{ number_format($totalDealValue, 2) }}
                    </div>
                </div>


                <div style="background:#f9fafb; padding:18px; border-radius:10px;">
                    <div style="font-size:13px; color:#6b7280;">
                        Pipeline
                    </div>

                    <div style="font-size:21px; font-weight:700; margin-top:6px;">
                        ₦{{ number_format($pipelineValue, 2) }}
                    </div>
                </div>


                <div style="background:#f0fdf4; padding:18px; border-radius:10px;">
                    <div style="font-size:13px; color:#166534;">
                        Won Value
                    </div>

                    <div style="font-size:21px; font-weight:700; margin-top:6px; color:#166534;">
                        ₦{{ number_format($wonValue, 2) }}
                    </div>
                </div>


                <div style="background:#fef2f2; padding:18px; border-radius:10px;">
                    <div style="font-size:13px; color:#991b1b;">
                        Lost Value
                    </div>

                    <div style="font-size:21px; font-weight:700; margin-top:6px; color:#991b1b;">
                        ₦{{ number_format($lostValue, 2) }}
                    </div>
                </div>

            </div>

        </div>


        {{-- Lead Overview --}}
        <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <h2 style="font-size:19px; font-weight:700; margin:0 0 20px;">
                Lead Overview
            </h2>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">

                <div style="padding:14px; background:#f9fafb; border-radius:8px;">
                    <span style="color:#6b7280;">New</span>
                    <strong style="float:right;">
                        {{ $newLeads }}
                    </strong>
                </div>

                <div style="padding:14px; background:#f9fafb; border-radius:8px;">
                    <span style="color:#6b7280;">Contacted</span>
                    <strong style="float:right;">
                        {{ $contactedLeads }}
                    </strong>
                </div>

                <div style="padding:14px; background:#f9fafb; border-radius:8px;">
                    <span style="color:#6b7280;">Qualified</span>
                    <strong style="float:right;">
                        {{ $qualifiedLeads }}
                    </strong>
                </div>

                <div style="padding:14px; background:#f9fafb; border-radius:8px;">
                    <span style="color:#6b7280;">Converted</span>
                    <strong style="float:right;">
                        {{ $convertedLeads }}
                    </strong>
                </div>

                <div style="padding:14px; background:#fef2f2; border-radius:8px;">
                    <span style="color:#991b1b;">Lost</span>
                    <strong style="float:right;">
                        {{ $lostLeads }}
                    </strong>
                </div>

                <div style="padding:14px; background:#eff6ff; border-radius:8px;">
                    <span style="color:#1d4ed8;">Conversion Rate</span>
                    <strong style="float:right;">
                        {{ $leadConversionRate }}%
                    </strong>
                </div>

            </div>

        </div>

    </div>


    {{-- Deal Pipeline --}}
    <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05); margin-bottom:25px;">

        <h2 style="font-size:19px; font-weight:700; margin:0 0 22px;">
            Deal Pipeline Breakdown
        </h2>

        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:15px;">

            @foreach($dealStageReports as $stage => $report)

                @php
                    $stageNames = [
                        'new' => 'New',
                        'qualified' => 'Qualified',
                        'proposal' => 'Proposal',
                        'negotiation' => 'Negotiation',
                        'won' => 'Won',
                        'lost' => 'Lost',
                    ];
                @endphp

                <div style="background:#f9fafb; padding:18px; border-radius:10px;">

                    <div style="font-weight:700;">
                        {{ $stageNames[$stage] }}
                    </div>

                    <div style="font-size:24px; font-weight:700; margin-top:8px;">
                        {{ $report['count'] }}
                    </div>

                    <div style="font-size:13px; color:#6b7280; margin-top:5px;">
                        ₦{{ number_format($report['value'], 2) }}
                    </div>

                </div>

            @endforeach

        </div>

    </div>


    {{-- Tasks + Meetings --}}
    <div style="
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:20px;
        margin-bottom:25px;
    ">

        {{-- Tasks --}}
        <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <h2 style="font-size:19px; font-weight:700; margin:0 0 20px;">
                Task Performance
            </h2>

            <div style="padding:13px 0; border-bottom:1px solid #f1f5f9;">
                Pending
                <strong style="float:right;">
                    {{ $pendingTasks }}
                </strong>
            </div>

            <div style="padding:13px 0; border-bottom:1px solid #f1f5f9;">
                In Progress
                <strong style="float:right;">
                    {{ $inProgressTasks }}
                </strong>
            </div>

            <div style="padding:13px 0; border-bottom:1px solid #f1f5f9;">
                Completed
                <strong style="float:right;">
                    {{ $completedTasks }}
                </strong>
            </div>

            <div style="padding:13px 0; color:#dc2626;">
                Overdue
                <strong style="float:right;">
                    {{ $overdueTasks }}
                </strong>
            </div>

        </div>


        {{-- Meetings --}}
        <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <h2 style="font-size:19px; font-weight:700; margin:0 0 20px;">
                Meeting Performance
            </h2>

            <div style="padding:13px 0; border-bottom:1px solid #f1f5f9;">
                Total Meetings
                <strong style="float:right;">
                    {{ $totalMeetings }}
                </strong>
            </div>

            <div style="padding:13px 0; border-bottom:1px solid #f1f5f9;">
                Scheduled
                <strong style="float:right;">
                    {{ $scheduledMeetings }}
                </strong>
            </div>

            <div style="padding:13px 0; border-bottom:1px solid #f1f5f9;">
                Completed
                <strong style="float:right;">
                    {{ $completedMeetings }}
                </strong>
            </div>

            <div style="padding:13px 0; color:#dc2626;">
                Cancelled
                <strong style="float:right;">
                    {{ $cancelledMeetings }}
                </strong>
            </div>

        </div>

    </div>


    {{-- Recent Deals --}}
    <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05); margin-bottom:25px;">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">

            <h2 style="font-size:19px; font-weight:700; margin:0;">
                Recent Deals
            </h2>

            <a href="{{ route('deals') }}"
               style="color:#2563eb; text-decoration:none; font-size:13px; font-weight:600;">
                View Deals →
            </a>

        </div>


        @forelse($recentDeals as $deal)

            <div style="display:flex; justify-content:space-between; align-items:center; padding:14px 0; border-bottom:1px solid #f1f5f9;">

                <div>
                    <div style="font-weight:600;">
                        {{ $deal->name }}
                    </div>

                    <div style="font-size:13px; color:#6b7280;">
                        {{ $deal->customer?->name ?? 'No customer' }}
                    </div>
                </div>

                <div style="font-weight:700;">
                    ₦{{ number_format($deal->value, 2) }}
                </div>

            </div>

        @empty

            <p style="color:#9ca3af;">
                No deals available.
            </p>

        @endforelse

    </div>


    {{-- Recent Leads --}}
    <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05); margin-bottom:25px;">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">

            <h2 style="font-size:19px; font-weight:700; margin:0;">
                Recent Leads
            </h2>

            <a href="{{ route('leads') }}"
               style="color:#2563eb; text-decoration:none; font-size:13px; font-weight:600;">
                View Leads →
            </a>

        </div>


        @forelse($recentLeads as $lead)

            <div style="display:flex; justify-content:space-between; align-items:center; padding:14px 0; border-bottom:1px solid #f1f5f9;">

                <div>
                    <div style="font-weight:600;">
                        {{ $lead->name }}
                    </div>

                    <div style="font-size:13px; color:#6b7280;">
                        {{ $lead->company ?: $lead->email }}
                    </div>
                </div>

                <div style="font-weight:600;">
                    {{ ucfirst($lead->status) }}
                </div>

            </div>

        @empty

            <p style="color:#9ca3af;">
                No leads available.
            </p>

        @endforelse

    </div>


    {{-- Recent Meetings --}}
    <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">

            <h2 style="font-size:19px; font-weight:700; margin:0;">
                Recent Meetings
            </h2>

            <a href="{{ route('meetings') }}"
               style="color:#2563eb; text-decoration:none; font-size:13px; font-weight:600;">
                View Meetings →
            </a>

        </div>


        @forelse($recentMeetings as $meeting)

            <div style="display:flex; justify-content:space-between; align-items:center; padding:14px 0; border-bottom:1px solid #f1f5f9;">

                <div>
                    <div style="font-weight:600;">
                        {{ $meeting->title }}
                    </div>

                    <div style="font-size:13px; color:#6b7280;">
                        {{ $meeting->start_at->format('M d, Y · h:i A') }}
                    </div>
                </div>

                <div style="font-weight:600;">
                    {{ ucfirst($meeting->status) }}
                </div>

            </div>

        @empty

            <p style="color:#9ca3af;">
                No meetings available.
            </p>

        @endforelse

    </div>

</div>

@endsection