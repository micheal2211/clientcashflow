@extends('layouts.app')

@section('content')

<div style="padding:30px;">

    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">

        <div>
            <h1 style="font-size:28px; font-weight:700; margin:0;">
                Meetings
            </h1>

            <p style="color:#6b7280; margin-top:5px;">
                Schedule and manage your customer meetings.
            </p>
        </div>

        <a href="{{ route('meetings.create') }}"
           style="background:#2563eb; color:white; padding:12px 20px; border-radius:8px; text-decoration:none; font-weight:600;">
            + Add Meeting
        </a>

    </div>


    {{-- Success --}}
    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:14px 18px; border-radius:8px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif


    {{-- Statistics --}}
    <div style="display:grid; grid-template-columns:repeat(5, 1fr); gap:15px; margin-bottom:25px;">

        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
            <p style="color:#6b7280; margin:0;">Total</p>
            <h2 style="font-size:26px; margin:8px 0 0;">
                {{ $totalMeetings }}
            </h2>
        </div>

        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
            <p style="color:#6b7280; margin:0;">Scheduled</p>
            <h2 style="font-size:26px; margin:8px 0 0;">
                {{ $scheduledMeetings }}
            </h2>
        </div>

        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
            <p style="color:#6b7280; margin:0;">Completed</p>
            <h2 style="font-size:26px; margin:8px 0 0;">
                {{ $completedMeetings }}
            </h2>
        </div>

        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
            <p style="color:#6b7280; margin:0;">Cancelled</p>
            <h2 style="font-size:26px; margin:8px 0 0;">
                {{ $cancelledMeetings }}
            </h2>
        </div>

        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
            <p style="color:#6b7280; margin:0;">Upcoming</p>
            <h2 style="font-size:26px; margin:8px 0 0;">
                {{ $upcomingMeetings }}
            </h2>
        </div>

    </div>


    {{-- Search + Filters --}}
    <div style="background:white; padding:20px; border-radius:12px; margin-bottom:25px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        <form method="GET"
              action="{{ route('meetings') }}"
              style="display:grid; grid-template-columns:2fr 1fr 1fr auto; gap:12px;">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search meetings, customer, location..."
                style="padding:11px 13px; border:1px solid #d1d5db; border-radius:8px;"
            >

            <select
                name="status"
                style="padding:11px 13px; border:1px solid #d1d5db; border-radius:8px;"
            >
                <option value="">All Statuses</option>

                <option value="scheduled"
                    {{ request('status') === 'scheduled' ? 'selected' : '' }}>
                    Scheduled
                </option>

                <option value="completed"
                    {{ request('status') === 'completed' ? 'selected' : '' }}>
                    Completed
                </option>

                <option value="cancelled"
                    {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                    Cancelled
                </option>
            </select>

            <select
                name="type"
                style="padding:11px 13px; border:1px solid #d1d5db; border-radius:8px;"
            >
                <option value="">All Types</option>

                <option value="call"
                    {{ request('type') === 'call' ? 'selected' : '' }}>
                    Call
                </option>

                <option value="online"
                    {{ request('type') === 'online' ? 'selected' : '' }}>
                    Online
                </option>

                <option value="in_person"
                    {{ request('type') === 'in_person' ? 'selected' : '' }}>
                    In Person
                </option>
            </select>

            <button
                type="submit"
                style="background:#111827; color:white; border:none; padding:11px 18px; border-radius:8px; cursor:pointer; font-weight:600;"
            >
                Filter
            </button>

        </form>

    </div>


    {{-- Meetings Table --}}
    <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        <div style="overflow-x:auto;">

            <table style="width:100%; border-collapse:collapse;">

                <thead style="background:#f9fafb;">

                    <tr>

                        <th style="text-align:left; padding:16px; border-bottom:1px solid #e5e7eb;">
                            Meeting
                        </th>

                        <th style="text-align:left; padding:16px; border-bottom:1px solid #e5e7eb;">
                            Customer
                        </th>

                        <th style="text-align:left; padding:16px; border-bottom:1px solid #e5e7eb;">
                            Date & Time
                        </th>

                        <th style="text-align:left; padding:16px; border-bottom:1px solid #e5e7eb;">
                            Type
                        </th>

                        <th style="text-align:left; padding:16px; border-bottom:1px solid #e5e7eb;">
                            Status
                        </th>

                        <th style="text-align:left; padding:16px; border-bottom:1px solid #e5e7eb;">
                            Assigned To
                        </th>

                        <th style="text-align:left; padding:16px; border-bottom:1px solid #e5e7eb;">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($meetings as $meeting)

                        <tr>

                            {{-- Meeting --}}
                            <td style="padding:16px; border-bottom:1px solid #f1f5f9;">

                                <div style="font-weight:600;">
                                    {{ $meeting->title }}
                                </div>

                                @if($meeting->location)
                                    <div style="font-size:13px; color:#6b7280; margin-top:4px;">
                                        {{ $meeting->location }}
                                    </div>
                                @endif

                            </td>


                            {{-- Customer --}}
                            <td style="padding:16px; border-bottom:1px solid #f1f5f9;">

                                @if($meeting->customer)

                                    <div style="font-weight:600;">
                                        {{ $meeting->customer->name }}
                                    </div>

                                    @if($meeting->customer->company)
                                        <div style="font-size:13px; color:#6b7280;">
                                            {{ $meeting->customer->company }}
                                        </div>
                                    @endif

                                @else

                                    <span style="color:#9ca3af;">
                                        No customer
                                    </span>

                                @endif

                            </td>


                            {{-- Date & Time --}}
                            <td style="padding:16px; border-bottom:1px solid #f1f5f9;">

                                <div style="font-weight:600;">
                                    {{ $meeting->start_at->format('M d, Y') }}
                                </div>

                                <div style="font-size:13px; color:#6b7280;">
                                    {{ $meeting->start_at->format('h:i A') }}

                                    @if($meeting->end_at)
                                        - {{ $meeting->end_at->format('h:i A') }}
                                    @endif
                                </div>

                            </td>


                            {{-- Type --}}
                            <td style="padding:16px; border-bottom:1px solid #f1f5f9;">

                                @if($meeting->type === 'in_person')
                                    In Person
                                @elseif($meeting->type === 'online')
                                    Online
                                @else
                                    Call
                                @endif

                            </td>


                            {{-- Status --}}
                            <td style="padding:16px; border-bottom:1px solid #f1f5f9;">

                                @if($meeting->status === 'scheduled')

                                    <span style="background:#dbeafe; color:#1d4ed8; padding:5px 10px; border-radius:999px; font-size:12px; font-weight:600;">
                                        Scheduled
                                    </span>

                                @elseif($meeting->status === 'completed')

                                    <span style="background:#dcfce7; color:#166534; padding:5px 10px; border-radius:999px; font-size:12px; font-weight:600;">
                                        Completed
                                    </span>

                                @else

                                    <span style="background:#fee2e2; color:#991b1b; padding:5px 10px; border-radius:999px; font-size:12px; font-weight:600;">
                                        Cancelled
                                    </span>

                                @endif

                            </td>


                            {{-- Assigned --}}
                            <td style="padding:16px; border-bottom:1px solid #f1f5f9;">
                                {{ $meeting->assigned_to ?: 'Unassigned' }}
                            </td>


                            {{-- Actions --}}
                            <td style="padding:16px; border-bottom:1px solid #f1f5f9; white-space:nowrap;">

                                <div style="display:flex; gap:8px; align-items:center;">

                                    <a href="{{ route('meetings.show', $meeting) }}"
                                       style="background:#eff6ff; color:#1d4ed8; padding:7px 11px; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600;">
                                        View
                                    </a>

                                    <a href="{{ route('meetings.edit', $meeting) }}"
                                       style="background:#f3f4f6; color:#111827; padding:7px 11px; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600;">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('meetings.destroy', $meeting) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this meeting?');"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            style="background:#fee2e2; color:#b91c1c; border:none; padding:7px 11px; border-radius:7px; font-size:13px; font-weight:600; cursor:pointer;"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" style="padding:60px 20px; text-align:center;">

                                <div style="font-size:40px;">
                                    📅
                                </div>

                                <h3 style="font-size:18px; font-weight:700; margin-top:10px;">
                                    No meetings found
                                </h3>

                                <p style="color:#6b7280; margin-top:5px;">
                                    Schedule your first customer meeting.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        @if($meetings->hasPages())

            <div style="padding:18px; border-top:1px solid #e5e7eb;">
                {{ $meetings->links() }}
            </div>

        @endif

    </div>

</div>

@endsection