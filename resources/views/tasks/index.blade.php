@extends('layouts.app')



@section('content')



<div style="padding:30px;">



    {{-- Header --}}

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">



        <div>

            <h1 style="font-size:28px; font-weight:700; margin:0;">

                Tasks

            </h1>



            <p style="color:#6b7280; margin-top:5px;">

                Manage activities and keep your team organized.

            </p>

        </div>



        <a href="{{ route('tasks.create') }}"

           style="background:#2563eb; color:white; padding:12px 20px; border-radius:8px; text-decoration:none; font-weight:600;">

            + Add Task

        </a>



    </div>





    {{-- Success Message --}}

    @if(session('success'))

        <div style="background:#dcfce7; color:#166534; padding:14px 18px; border-radius:8px; margin-bottom:20px;">

            {{ session('success') }}

        </div>

    @endif





    {{-- Statistics --}}

    <div style="display:grid; grid-template-columns:repeat(5, 1fr); gap:15px; margin-bottom:25px;">



        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <p style="color:#6b7280; margin:0;">Total Tasks</p>

            <h2 style="font-size:26px; margin:8px 0 0;">

                {{ $totalTasks }}

            </h2>

        </div>



        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <p style="color:#6b7280; margin:0;">Pending</p>

            <h2 style="font-size:26px; margin:8px 0 0;">

                {{ $pendingTasks }}

            </h2>

        </div>



        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <p style="color:#6b7280; margin:0;">In Progress</p>

            <h2 style="font-size:26px; margin:8px 0 0;">

                {{ $inProgressTasks }}

            </h2>

        </div>



        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <p style="color:#6b7280; margin:0;">Completed</p>

            <h2 style="font-size:26px; margin:8px 0 0;">

                {{ $completedTasks }}

            </h2>

        </div>



        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

            <p style="color:#6b7280; margin:0;">Overdue</p>

            <h2 style="font-size:26px; margin:8px 0 0;">

                {{ $overdueTasks }}

            </h2>

        </div>



    </div>





    {{-- Search & Filters --}}

    <div style="background:white; padding:20px; border-radius:12px; margin-bottom:25px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">



        <form method="GET" action="{{ route('tasks') }}"

              style="display:grid; grid-template-columns:2fr 1fr 1fr auto; gap:12px;">



            <input

                type="text"

                name="search"

                value="{{ request('search') }}"

                placeholder="Search tasks, customer or assignee..."

                style="padding:11px 13px; border:1px solid #d1d5db; border-radius:8px;"

            >



            <select

                name="status"

                style="padding:11px 13px; border:1px solid #d1d5db; border-radius:8px;"

            >

                <option value="">All Statuses</option>

                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>

                    Pending

                </option>

                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>

                    In Progress

                </option>

                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>

                    Completed

                </option>

            </select>



            <select

                name="priority"

                style="padding:11px 13px; border:1px solid #d1d5db; border-radius:8px;"

            >

                <option value="">All Priorities</option>

                <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>

                    Low

                </option>

                <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>

                    Medium

                </option>

                <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>

                    High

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





    {{-- Tasks Table --}}

    <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.05);">



        <div style="overflow-x:auto;">



            <table style="width:100%; border-collapse:collapse;">



                <thead style="background:#f9fafb;">



                    <tr>



                        <th style="text-align:left; padding:16px; border-bottom:1px solid #e5e7eb;">

                            Task

                        </th>



                        <th style="text-align:left; padding:16px; border-bottom:1px solid #e5e7eb;">

                            Customer

                        </th>



                        <th style="text-align:left; padding:16px; border-bottom:1px solid #e5e7eb;">

                            Priority

                        </th>



                        <th style="text-align:left; padding:16px; border-bottom:1px solid #e5e7eb;">

                            Status

                        </th>



                        <th style="text-align:left; padding:16px; border-bottom:1px solid #e5e7eb;">

                            Due Date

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



                    @forelse($tasks as $task)



                        <tr>



                            {{-- Task --}}

                            <td style="padding:16px; border-bottom:1px solid #f1f5f9;">

                                <div style="font-weight:600; color:#111827;">

                                    {{ $task->title }}

                                </div>



                                @if($task->description)

                                    <div style="font-size:13px; color:#6b7280; margin-top:4px;">

                                        {{ \Illuminate\Support\Str::limit($task->description, 60) }}

                                    </div>

                                @endif

                            </td>





                            {{-- Customer --}}

                            <td style="padding:16px; border-bottom:1px solid #f1f5f9;">



                                @if($task->customer)



                                    <div style="font-weight:600;">

                                        {{ $task->customer->name }}

                                    </div>



                                    @if($task->customer->company)

                                        <div style="font-size:13px; color:#6b7280;">

                                            {{ $task->customer->company }}

                                        </div>

                                    @endif



                                @else



                                    <span style="color:#9ca3af;">

                                        No customer

                                    </span>



                                @endif



                            </td>





                            {{-- Priority --}}

                            <td style="padding:16px; border-bottom:1px solid #f1f5f9;">



                                @if($task->priority === 'high')



                                    <span style="background:#fee2e2; color:#991b1b; padding:5px 10px; border-radius:999px; font-size:12px; font-weight:600;">

                                        High

                                    </span>



                                @elseif($task->priority === 'medium')



                                    <span style="background:#fef3c7; color:#92400e; padding:5px 10px; border-radius:999px; font-size:12px; font-weight:600;">

                                        Medium

                                    </span>



                                @else



                                    <span style="background:#dcfce7; color:#166534; padding:5px 10px; border-radius:999px; font-size:12px; font-weight:600;">

                                        Low

                                    </span>



                                @endif



                            </td>





                            {{-- Status --}}

                            <td style="padding:16px; border-bottom:1px solid #f1f5f9;">



                                @if($task->status === 'completed')



                                    <span style="background:#dcfce7; color:#166534; padding:5px 10px; border-radius:999px; font-size:12px; font-weight:600;">

                                        Completed

                                    </span>



                                @elseif($task->status === 'in_progress')



                                    <span style="background:#dbeafe; color:#1d4ed8; padding:5px 10px; border-radius:999px; font-size:12px; font-weight:600;">

                                        In Progress

                                    </span>



                                @else



                                    <span style="background:#f3f4f6; color:#374151; padding:5px 10px; border-radius:999px; font-size:12px; font-weight:600;">

                                        Pending

                                    </span>



                                @endif



                            </td>





                            {{-- Due Date --}}

                            <td style="padding:16px; border-bottom:1px solid #f1f5f9;">



                                @if($task->due_date)



                                    <span style="

                                        color:

                                        {{ $task->status !== 'completed' && $task->due_date->isPast() ? '#dc2626' : '#374151' }};

                                        font-weight:

                                        {{ $task->status !== 'completed' && $task->due_date->isPast() ? '600' : '400' }};

                                    ">

                                        {{ $task->due_date->format('M d, Y') }}

                                    </span>



                                @else



                                    <span style="color:#9ca3af;">

                                        No due date

                                    </span>



                                @endif



                            </td>





                            {{-- Assigned To --}}

                            <td style="padding:16px; border-bottom:1px solid #f1f5f9;">

                                {{ $task->assigned_to ?: 'Unassigned' }}

                            </td>





                            {{-- Actions --}}
                            <td style="padding:16px; border-bottom:1px solid #f1f5f9; white-space:nowrap;">
                                <div style="display:flex; gap:8px; align-items:center;">
                                    <a href="{{ route('tasks.show', $task) }}"
                                       style="background:#eff6ff; color:#1d4ed8; padding:7px 11px; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600;">
                                        View
                                    </a>

                                    @if (in_array(auth()->user()->role, ['owner', 'manager'], true))
                                        <a href="{{ route('tasks.edit', $task) }}"
                                           style="background:#f3f4f6; color:#111827; padding:7px 11px; border-radius:7px; text-decoration:none; font-size:13px; font-weight:600;">
                                            Edit
                                        </a>

                                        <form action="{{ route('tasks.destroy', $task) }}"
                                              method="POST"
                                              style="display:inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this task?');">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                style="background:#fee2e2; color:#b91c1c; border:none; padding:7px 11px; border-radius:7px; font-size:13px; font-weight:600; cursor:pointer;"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>



                        </tr>



                    @empty



                        <tr>



                            <td colspan="7" style="padding:60px 20px; text-align:center;">



                                <div style="font-size:40px;">

                                    ✅

                                </div>



                                <h3 style="font-size:18px; font-weight:700; margin-top:10px;">

                                    No tasks found

                                </h3>



                                <p style="color:#6b7280; margin-top:5px;">

                                    Create your first task to start managing your team's work.

                                </p>



                            </td>



                        </tr>



                    @endforelse



                </tbody>



            </table>



        </div>





        {{-- Pagination --}}

        @if($tasks->hasPages())



            <div style="padding:18px; border-top:1px solid #e5e7eb;">

                {{ $tasks->links() }}

            </div>



        @endif



    </div>



</div>



@endsection
