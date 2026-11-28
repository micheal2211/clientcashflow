@extends('layouts.app')

@section('content')

<div style="padding:30px;">

    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">

        <div>
            <h1 style="font-size:28px; font-weight:700; margin:0;">
                Add Meeting
            </h1>

            <p style="color:#6b7280; margin-top:5px;">
                Schedule a new customer meeting.
            </p>
        </div>

        <a href="{{ route('meetings') }}"
           style="background:#f3f4f6; color:#111827; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
            ← Back to Meetings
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
    <form action="{{ route('meetings.store') }}"
          method="POST"
          style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">

        @csrf

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

            {{-- Meeting Title --}}
            <div style="grid-column:1 / -1;">

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Meeting Title
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="e.g. Product Demo with Client"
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
                            {{ old('customer_id') == $customer->id ? 'selected' : '' }}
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
                    value="{{ old('assigned_to') }}"
                    placeholder="e.g. Michael"
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

            </div>


            {{-- Start Date & Time --}}
            <div>

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Start Date & Time
                </label>

                <input
                    type="datetime-local"
                    name="start_at"
                    value="{{ old('start_at') }}"
                    required
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

            </div>


            {{-- End Date & Time --}}
            <div>

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    End Date & Time
                </label>

                <input
                    type="datetime-local"
                    name="end_at"
                    value="{{ old('end_at') }}"
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

            </div>


            {{-- Meeting Type --}}
            <div>

                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Meeting Type
                </label>

                <select
                    name="type"
                    required
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >

                    <option value="online" {{ old('type', 'online') === 'online' ? 'selected' : '' }}>
                        Online
                    </option>

                    <option value="call" {{ old('type') === 'call' ? 'selected' : '' }}>
                        Phone Call
                    </option>

                    <option value="in_person" {{ old('type') === 'in_person' ? 'selected' : '' }}>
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

                    <option value="scheduled" {{ old('status', 'scheduled') === 'scheduled' ? 'selected' : '' }}>
                        Scheduled
                    </option>

                    <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>
                        Completed
                    </option>

                    <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>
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
                    value="{{ old('location') }}"
                    placeholder="e.g. Google Meet link, office address, or phone"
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
                    placeholder="Add meeting agenda, notes, or preparation details..."
                    style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                >{{ old('notes') }}</textarea>

            </div>

        </div>


        {{-- Buttons --}}
        <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:25px;">

            <a href="{{ route('meetings') }}"
               style="background:#f3f4f6; color:#111827; padding:12px 20px; border-radius:8px; text-decoration:none; font-weight:600;">
                Cancel
            </a>

            <button
                type="submit"
                style="background:#2563eb; color:white; border:none; padding:12px 22px; border-radius:8px; font-weight:600; cursor:pointer;"
            >
                Save Meeting
            </button>

        </div>

    </form>

</div>

@endsection
