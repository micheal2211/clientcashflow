@extends('layouts.app')

@section('content')

<div style="padding:30px;">

    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">

        <div>
            <h1 style="font-size:28px; font-weight:700; margin:0;">
                Edit Task
            </h1>

            <p style="color:#6b7280; margin-top:5px;">
                Update task information.
            </p>
        </div>

        <a href="{{ route('tasks.show', $task) }}"
           style="background:#f3f4f6; color:#111827; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
            ← Back
        </a>

    </div>


    {{-- Validation Errors --}}
    @if ($errors->any())

        <div style="background:#fee2e2; color:#991b1b; padding:15px 18px; border-radius:8px; margin-bottom:20px;">

            <strong>Please fix the following errors:</strong>

            <ul style="margin-top:10px; padding-left:20px;">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    {{-- Form --}}
    <form action="{{ route('tasks.update', $task) }}"
          method="POST"
          style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">

        @csrf
        @method('PUT')


        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

            {{-- Task Title --}}
            <div style="grid-column:1 / -1;">

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Task Title
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $task->title) }}"
                    required
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

            </div>


            {{-- Customer --}}
            <div>

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Customer
                </label>

                <select
                    name="customer_id"
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

                    <option value="">-- Select Customer --</option>

                    @foreach ($customers as $customer)

                        <option
                            value="{{ $customer->id }}"
                            {{ old('customer_id', $task->customer_id) == $customer->id ? 'selected' : '' }}
                        >
                            {{ $customer->name }}

                            @if($customer->company)
                                - {{ $customer->company }}
                            @endif
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Assigned To --}}
            <div>

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Assigned To
                </label>

                <input
                    type="text"
                    name="assigned_to"
                    value="{{ old('assigned_to', $task->assigned_to) }}"
                    placeholder="e.g. Michael"
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

            </div>


            {{-- Priority --}}
            <div>

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Priority
                </label>

                <select
                    name="priority"
                    required
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

                    <option value="low"
                        {{ old('priority', $task->priority) === 'low' ? 'selected' : '' }}>
                        Low
                    </option>

                    <option value="medium"
                        {{ old('priority', $task->priority) === 'medium' ? 'selected' : '' }}>
                        Medium
                    </option>

                    <option value="high"
                        {{ old('priority', $task->priority) === 'high' ? 'selected' : '' }}>
                        High
                    </option>

                </select>

            </div>


            {{-- Status --}}
            <div>

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Status
                </label>

                <select
                    name="status"
                    required
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

                    <option value="pending"
                        {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="in_progress"
                        {{ old('status', $task->status) === 'in_progress' ? 'selected' : '' }}>
                        In Progress
                    </option>

                    <option value="completed"
                        {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>
                        Completed
                    </option>

                </select>

            </div>


            {{-- Due Date --}}
            <div>

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Due Date
                </label>

                <input
                    type="date"
                    name="due_date"
                    value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

            </div>


            {{-- Description --}}
            <div style="grid-column:1 / -1;">

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="6"
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >{{ old('description', $task->description) }}</textarea>

            </div>

        </div>


        {{-- Buttons --}}
        <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:25px;">

            <a href="{{ route('tasks.show', $task) }}"
               style="background:#f3f4f6; color:#111827; padding:12px 20px; border-radius:8px; text-decoration:none; font-weight:600;">
                Cancel
            </a>

            <button
                type="submit"
                style="background:#2563eb; color:white; border:none; padding:12px 22px; border-radius:8px; font-weight:600; cursor:pointer;"
            >
                Update Task
            </button>

        </div>

    </form>

</div>

@endsection