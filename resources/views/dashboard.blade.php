@extends('layouts.app')

@section('content')

<div style="padding:30px;">

    {{-- Header --}}
    <div style="margin-bottom:30px;">

        <h1 style="font-size:30px; font-weight:700; margin:0;">
            Dashboard
        </h1>

        <p style="color:#6b7280; margin-top:6px;">
            Welcome back. Here's what's happening in your CRM.
        </p>

    </div>


    {{-- Main Statistics --}}
    <div style="
        display:grid;
        grid-template-columns:repeat(4, 1fr);
        gap:18px;
        margin-bottom:25px;
    ">

        {{-- Customers --}}
        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="color:#6b7280; font-size:14px;">
                Total Customers
            </div>

            <div style="font-size:30px; font-weight:700; margin-top:8px;">
                {{ $totalCustomers }}
            </div>

            <div style="color:#16a34a; font-size:13px; margin-top:8px;">
                {{ $activeCustomers }} active
            </div>

        </div>


        {{-- Leads --}}
        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="color:#6b7280; font-size:14px;">
                Total Leads
            </div>

            <div style="font-size:30px; font-weight:700; margin-top:8px;">
                {{ $totalLeads }}
            </div>

            <div style="color:#2563eb; font-size:13px; margin-top:8px;">
                {{ $newLeads }} new
            </div>

        </div>


        {{-- Deals --}}
        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="color:#6b7280; font-size:14px;">
                Total Deals
            </div>

            <div style="font-size:30px; font-weight:700; margin-top:8px;">
                {{ $totalDeals }}
            </div>

            <div style="color:#16a34a; font-size:13px; margin-top:8px;">
                ₦{{ number_format($wonValue, 2) }} won
            </div>

        </div>


        {{-- Tasks --}}
        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="color:#6b7280; font-size:14px;">
                Total Tasks
            </div>

            <div style="font-size:30px; font-weight:700; margin-top:8px;">
                {{ $totalTasks }}
            </div>

            <div style="color:#dc2626; font-size:13px; margin-top:8px;">
                {{ $overdueTasks }} overdue
            </div>

        </div>

    </div>



    {{-- Meetings --}}
<div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

    <div style="color:#6b7280; font-size:14px;">
        Total Meetings
    </div>

    <div style="font-size:30px; font-weight:700; margin-top:8px;">
        {{ $totalMeetings }}
    </div>

    <div style="color:#2563eb; font-size:13px; margin-top:8px;">
        {{ $scheduledMeetings }} scheduled
    </div>

</div>


    {{-- Business Overview --}}
    <div style="
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:20px;
        margin-bottom:25px;
    ">

        {{-- Sales Pipeline --}}
        <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="display:flex; justify-content:space-between; align-items:center;">

                <div>
                    <h2 style="font-size:19px; font-weight:700; margin:0;">
                        Sales Pipeline
                    </h2>

                    <p style="color:#6b7280; font-size:13px; margin-top:5px;">
                        Current deal performance
                    </p>
                </div>

                <a href="{{ route('deals') }}"
                   style="color:#2563eb; text-decoration:none; font-size:13px; font-weight:600;">
                    View Deals →
                </a>

            </div>


            <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-top:25px;">

                <div style="background:#f9fafb; padding:18px; border-radius:10px;">

                    <div style="font-size:13px; color:#6b7280;">
                        Pipeline Value
                    </div>

                    <div style="font-size:22px; font-weight:700; margin-top:7px;">
                        ₦{{ number_format($pipelineValue, 2) }}
                    </div>

                </div>


                <div style="background:#f9fafb; padding:18px; border-radius:10px;">

                    <div style="font-size:13px; color:#6b7280;">
                        Won Deals
                    </div>

                    <div style="font-size:22px; font-weight:700; margin-top:7px;">
                        {{ $wonDeals }}
                    </div>

                </div>

            </div>

        </div>


        {{-- Task Overview --}}
        <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="display:flex; justify-content:space-between; align-items:center;">

                <div>
                    <h2 style="font-size:19px; font-weight:700; margin:0;">
                        Task Overview
                    </h2>

                    <p style="color:#6b7280; font-size:13px; margin-top:5px;">
                        Team activity
                    </p>
                </div>

                <a href="{{ route('tasks') }}"
                   style="color:#2563eb; text-decoration:none; font-size:13px; font-weight:600;">
                    View Tasks →
                </a>

            </div>


            <div style="margin-top:20px;">

                <div style="display:flex; justify-content:space-between; padding:12px 0; border-bottom:1px solid #f1f5f9;">
                    <span>Pending</span>
                    <strong>{{ $pendingTasks }}</strong>
                </div>

                <div style="display:flex; justify-content:space-between; padding:12px 0; border-bottom:1px solid #f1f5f9;">
                    <span>In Progress</span>
                    <strong>{{ $inProgressTasks }}</strong>
                </div>

                <div style="display:flex; justify-content:space-between; padding:12px 0;">
                    <span>Completed</span>
                    <strong>{{ $completedTasks }}</strong>
                </div>

            </div>

        </div>

    </div>


    {{-- Bottom Section --}}
    <div style="
        display:grid;
        grid-template-columns:1fr 1fr 1fr;
        gap:20px;
    ">

        {{-- Recent Customers --}}
        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">

                <h2 style="font-size:18px; font-weight:700; margin:0;">
                    Recent Customers
                </h2>

                <a href="{{ route('customers') }}"
                   style="color:#2563eb; font-size:13px; text-decoration:none;">
                    View All
                </a>

            </div>


            @forelse($recentCustomers as $customer)

                <div style="padding:13px 0; border-bottom:1px solid #f1f5f9;">

                    <div style="font-weight:600;">
                        {{ $customer->name }}
                    </div>

                    <div style="font-size:13px; color:#6b7280;">
                        {{ $customer->company ?: $customer->email }}
                    </div>

                </div>

            @empty

                <p style="color:#9ca3af;">
                    No customers yet.
                </p>

            @endforelse

        </div>


        {{-- Recent Deals --}}
        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">

                <h2 style="font-size:18px; font-weight:700; margin:0;">
                    Recent Deals
                </h2>

                <a href="{{ route('deals') }}"
                   style="color:#2563eb; font-size:13px; text-decoration:none;">
                    View All
                </a>

            </div>


            @forelse($recentDeals as $deal)

                <div style="padding:13px 0; border-bottom:1px solid #f1f5f9;">

                    <div style="font-weight:600;">
                        {{ $deal->name }}
                    </div>

                    <div style="font-size:13px; color:#6b7280;">
                        ₦{{ number_format($deal->value, 2) }}
                    </div>

                </div>

            @empty

                <p style="color:#9ca3af;">
                    No deals yet.
                </p>

            @endforelse

        </div>


        {{-- Upcoming Tasks --}}
        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">

                <h2 style="font-size:18px; font-weight:700; margin:0;">
                    Upcoming Tasks
                </h2>

                <a href="{{ route('tasks') }}"
                   style="color:#2563eb; font-size:13px; text-decoration:none;">
                    View All
                </a>

            </div>


            @forelse($upcomingTasks as $task)

                <div style="padding:13px 0; border-bottom:1px solid #f1f5f9;">

                    <div style="font-weight:600;">
                        {{ $task->title }}
                    </div>

                    <div style="font-size:13px; color:#6b7280;">
                        Due {{ $task->due_date->format('M d, Y') }}
                    </div>

                </div>

            @empty

                <p style="color:#9ca3af;">
                    No upcoming tasks.
                </p>

            @endforelse

        </div>

    </div>

</div>

@endsection