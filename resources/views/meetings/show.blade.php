@extends('layouts.app')

@section('content')

<div style="padding:30px;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">

        <div>
            <h1 style="font-size:28px; font-weight:700; margin:0;">
                Meeting Details
            </h1>

            <p style="color:#6b7280; margin-top:5px;">
                View meeting information.
            </p>
        </div>

        <a href="{{ route('meetings') }}"
           style="background:#f3f4f6; color:#111827; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
            ← Back to Meetings
        </a>

    </div>


    <div style="background:white; padding:30px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Title --}}
            <div style="grid-column:1 / -1;">
                <p style="color:#6b7280; margin:0 0 6px;">
                    Meeting Title
                </p>

                <h2 style="font-size:24px; font-weight:700; margin:0;">
                    {{ $meeting->title }}
                </h2>
            </div>


            {{-- Customer --}}
            <div>
                <p style="color:#6b7280; margin-bottom:6px;">
                    Customer
                </p>

                @if($meeting->customer)

                    <div style="font-weight:600;">
                        {{ $meeting->customer->name }}
                    </div>

                    @if($meeting->customer->company)
                        <div style="color:#6b7280;">
                            {{ $meeting->customer->company }}
                        </div>
                    @endif

                @else

                    <span style="color:#9ca3af;">
                        No customer
                    </span>

                @endif
            </div>


            {{-- Assigned To --}}
            <div>
                <p style="color:#6b7280; margin-bottom:6px;">
                    Assigned To
                </p>

                <div style="font-weight:600;">
                    {{ $meeting->assigned_to ?: 'Unassigned' }}
                </div>
            </div>


            {{-- Start --}}
            <div>
                <p style="color:#6b7280; margin-bottom:6px;">
                    Start
                </p>

                <div style="font-weight:600;">
                    {{ $meeting->start_at->format('F d, Y') }}
                </div>

                <div style="color:#6b7280; margin-top:3px;">
                    {{ $meeting->start_at->format('h:i A') }}
                </div>
            </div>


            {{-- End --}}
            <div>
                <p style="color:#6b7280; margin-bottom:6px;">
                    End
                </p>

                @if($meeting->end_at)

                    <div style="font-weight:600;">
                        {{ $meeting->end_at->format('F d, Y') }}
                    </div>

                    <div style="color:#6b7280; margin-top:3px;">
                        {{ $meeting->end_at->format('h:i A') }}
                    </div>

                @else

                    <span style="color:#9ca3af;">
                        No end time
                    </span>

                @endif
            </div>


            {{-- Type --}}
            <div>
                <p style="color:#6b7280; margin-bottom:6px;">
                    Meeting Type
                </p>

                @if($meeting->type === 'online')

                    <span style="background:#dbeafe; color:#1d4ed8; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:600;">
                        Online
                    </span>

                @elseif($meeting->type === 'in_person')

                    <span style="background:#f3e8ff; color:#7e22ce; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:600;">
                        In Person
                    </span>

                @else

                    <span style="background:#f3f4f6; color:#374151; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:600;">
                        Phone Call
                    </span>

                @endif
            </div>


            {{-- Status --}}
            <div>
                <p style="color:#6b7280; margin-bottom:6px;">
                    Status
                </p>

                @if($meeting->status === 'scheduled')

                    <span style="background:#dbeafe; color:#1d4ed8; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:600;">
                        Scheduled
                    </span>

                @elseif($meeting->status === 'completed')

                    <span style="background:#dcfce7; color:#166534; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:600;">
                        Completed
                    </span>

                @else

                    <span style="background:#fee2e2; color:#991b1b; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:600;">
                        Cancelled
                    </span>

                @endif
            </div>


            {{-- Location --}}
            <div style="grid-column:1 / -1;">

                <p style="color:#6b7280; margin-bottom:6px;">
                    Location / Meeting Link
                </p>

                <div style="background:#f9fafb; padding:15px; border-radius:8px;">
                    {{ $meeting->location ?: 'No location provided.' }}
                </div>

            </div>


            {{-- Notes --}}
            <div style="grid-column:1 / -1;">

                <p style="color:#6b7280; margin-bottom:6px;">
                    Notes
                </p>

                <div style="background:#f9fafb; padding:18px; border-radius:8px; line-height:1.6;">
                    {{ $meeting->notes ?: 'No notes provided.' }}
                </div>

            </div>


            {{-- Created --}}
            <div style="grid-column:1 / -1;">

                <p style="color:#6b7280; margin-bottom:6px;">
                    Created
                </p>

                <div>
                    {{ $meeting->created_at->format('F d, Y h:i A') }}
                </div>

            </div>

        </div>


        {{-- Actions --}}
        <div style="display:flex; gap:10px; margin-top:30px;">

            <a href="{{ route('meetings.edit', $meeting) }}"
               style="background:#2563eb; color:white; padding:11px 20px; border-radius:8px; text-decoration:none; font-weight:600;">
                Edit Meeting
            </a>

            <form action="{{ route('meetings.destroy', $meeting) }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this meeting?');">

                @csrf
                @method('DELETE')

                <button type="submit"
                        style="background:#fee2e2; color:#b91c1c; border:none; padding:11px 20px; border-radius:8px; font-weight:600; cursor:pointer;">
                    Delete Meeting
                </button>

            </form>

        </div>

    </div>

</div>

@endsection