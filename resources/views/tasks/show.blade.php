@extends('layouts.app')

@section('content')

<div style="padding:30px;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">

        <div>
            <h1 style="font-size:28px; font-weight:700; margin:0;">
                Task Details
            </h1>

            <p style="color:#6b7280; margin-top:5px;">
                View task information
            </p>
        </div>

        <a href="{{ route('tasks') }}"
           style="background:#f3f4f6; color:#111827; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
            ← Back to Tasks
        </a>

    </div>


    <div style="background:white; padding:30px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:25px;">

            {{-- Title --}}
            <div style="grid-column:1 / -1;">
                <p style="color:#6b7280; margin:0 0 6px;">
                    Task Title
                </p>

                <h2 style="font-size:24px; font-weight:700; margin:0;">
                    {{ $task->title }}
                </h2>
            </div>


            {{-- Customer --}}
            <div>
                <p style="color:#6b7280; margin-bottom:6px;">
                    Customer
                </p>

                @if($task->customer)
                    <div style="font-weight:600;">
                        {{ $task->customer->name }}
                    </div>

                    @if($task->customer->company)
                        <div style="color:#6b7280;">
                            {{ $task->customer->company }}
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
                    {{ $task->assigned_to ?: 'Unassigned' }}
                </div>
            </div>


            {{-- Priority --}}
            <div>
                <p style="color:#6b7280; margin-bottom:6px;">
                    Priority
                </p>

                @if($task->priority === 'high')
                    <span style="background:#fee2e2; color:#991b1b; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:600;">
                        High
                    </span>
                @elseif($task->priority === 'medium')
                    <span style="background:#fef3c7; color:#92400e; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:600;">
                        Medium
                    </span>
                @else
                    <span style="background:#dcfce7; color:#166534; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:600;">
                        Low
                    </span>
                @endif
            </div>


            {{-- Status --}}
            <div>
                <p style="color:#6b7280; margin-bottom:6px;">
                    Status
                </p>

                @if($task->status === 'completed')
                    <span style="background:#dcfce7; color:#166534; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:600;">
                        Completed
                    </span>
                @elseif($task->status === 'in_progress')
                    <span style="background:#dbeafe; color:#1d4ed8; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:600;">
                        In Progress
                    </span>
                @else
                    <span style="background:#f3f4f6; color:#374151; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:600;">
                        Pending
                    </span>
                @endif
            </div>


            {{-- Due Date --}}
            <div>
                <p style="color:#6b7280; margin-bottom:6px;">
                    Due Date
                </p>

                @if($task->due_date)
                    <div style="font-weight:600;">
                        {{ $task->due_date->format('F d, Y') }}
                    </div>
                @else
                    <span style="color:#9ca3af;">
                        No due date
                    </span>
                @endif
            </div>


            {{-- Created --}}
            <div>
                <p style="color:#6b7280; margin-bottom:6px;">
                    Created
                </p>

                <div>
                    {{ $task->created_at->format('F d, Y h:i A') }}
                </div>
            </div>


            {{-- Description --}}
            <div style="grid-column:1 / -1;">

                <p style="color:#6b7280; margin-bottom:6px;">
                    Description
                </p>

                <div style="background:#f9fafb; padding:18px; border-radius:8px; line-height:1.6;">
                    {{ $task->description ?: 'No description provided.' }}
                </div>

            </div>

        </div>


        {{-- Actions --}}
        <div style="display:flex; gap:10px; margin-top:30px;">

            <a href="{{ route('tasks.edit', $task) }}"
               style="background:#2563eb; color:white; padding:11px 20px; border-radius:8px; text-decoration:none; font-weight:600;">
                Edit Task
            </a>

            <form action="{{ route('tasks.destroy', $task) }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this task?');">

                @csrf
                @method('DELETE')

                <button type="submit"
                        style="background:#fee2e2; color:#b91c1c; border:none; padding:11px 20px; border-radius:8px; font-weight:600; cursor:pointer;">
                    Delete Task
                </button>

            </form>

        </div>

    </div>

</div>

@endsection