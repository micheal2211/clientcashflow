@extends('layouts.app')

@section('content')

<div style="padding:30px;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">

        <div>
            <h1 style="font-size:28px; font-weight:700; margin:0;">
                Edit Meeting
            </h1>

            <p style="color:#6b7280; margin-top:5px;">
                Update meeting information.
            </p>
        </div>

        <a href="{{ route('meetings.show', $meeting) }}"
           style="background:#f3f4f6; color:#111827; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
            ← Back
        </a>

    </div>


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


    <form action="{{ route('meetings.update', $meeting) }}"
          method="POST"
          style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">

        @csrf
        @method('PUT')

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

            {{-- Title --}}
            <div style="grid-column:1 / -1;">

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Meeting Title
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $meeting->title) }}"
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
                            {{ old('customer_id', $meeting->customer_id) == $customer->id ? 'selected' : '' }}
                        >
                            {{ $customer->name }}

                            @if($customer->company)
                                - {{ $customer->company }}
                            @endif
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Assigned --}}
            <div>

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Assigned To
                </label>

                <input
                    type="text"
                    name="assigned_to"
                    value="{{ old('assigned_to', $meeting->assigned_to) }}"
                    placeholder="e.g. Michael"
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

            </div>


            {{-- Start --}}
            <div>

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Start Date & Time
                </label>

                <input
                    type="datetime-local"
                    name="start_at"
                    value="{{ old('start_at', $meeting->start_at?->format('Y-m-d\TH:i')) }}"
                    required
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

            </div>


            {{-- End --}}
            <div>

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    End Date & Time
                </label>

                <input
                    type="datetime-local"
                    name="end_at"
                    value="{{ old('end_at', $meeting->end_at?->format('Y-m-d\TH:i')) }}"
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

            </div>


            {{-- Type --}}
            <div>

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Meeting Type
                </label>

                <select
                    name="type"
                    required
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

                    <option value="online"
                        {{ old('type', $meeting->type) === 'online' ? 'selected' : '' }}>
                        Online
                    </option>

                    <option value="call"
                        {{ old('type', $meeting->type) === 'call' ? 'selected' : '' }}>
                        Phone Call
                    </option>

                    <option value="in_person"
                        {{ old('type', $meeting->type) === 'in_person' ? 'selected' : '' }}>
                        In Person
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

                    <option value="scheduled"
                        {{ old('status', $meeting->status) === 'scheduled' ? 'selected' : '' }}>
                        Scheduled
                    </option>

                    <option value="completed"
                        {{ old('status', $meeting->status) === 'completed' ? 'selected' : '' }}>
                        Completed
                    </option>

                    <option value="cancelled"
                        {{ old('status', $meeting->status) === 'cancelled' ? 'selected' : '' }}>
                        Cancelled
                    </option>

                </select>

            </div>


            {{-- Location --}}
            <div style="grid-column:1 / -1;">

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Location / Meeting Link
                </label>

                <input
                    type="text"
                    name="location"
                    value="{{ old('location', $meeting->location) }}"
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

            </div>


            {{-- Notes --}}
            <div style="grid-column:1 / -1;">

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Notes
                </label>

                <textarea
                    name="notes"
                    rows="6"
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >{{ old('notes', $meeting->notes) }}</textarea>

            </div>

        </div>


        <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:25px;">

            <a href="{{ route('meetings.show', $meeting) }}"
               style="background:#f3f4f6; color:#111827; padding:12px 20px; border-radius:8px; text-decoration:none; font-weight:600;">
                Cancel
            </a>

            <button
                type="submit"
                style="background:#2563eb; color:white; border:none; padding:12px 22px; border-radius:8px; font-weight:600; cursor:pointer;"
            >
                Update Meeting
            </button>

        </div>

    </form>

</div>

@endsection