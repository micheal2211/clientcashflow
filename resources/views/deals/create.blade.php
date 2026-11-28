@extends('layouts.app')

@section('title', 'Add Deal - ClientFlow')

@section('content')

<div class="mx-auto max-w-4xl space-y-8">

    <!-- HEADER -->
    <div>

        <a
            href="{{ route('deals') }}"
            class="text-sm font-medium text-gray-500 hover:text-indigo-600"
        >
            ← Back to Deals
        </a>

        <h1 class="mt-4 text-3xl font-bold text-gray-900">
            Add Deal
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Create a new sales opportunity and add it to your pipeline.
        </p>

    </div>


    <!-- VALIDATION ERRORS -->
    @if ($errors->any())

        <div class="rounded-lg border border-red-200 bg-red-50 p-4">

            <h2 class="text-sm font-semibold text-red-800">
                Please fix the following:
            </h2>

            <ul class="mt-2 list-disc pl-5 text-sm text-red-700">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    <!-- FORM CARD -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b p-6">

            <h2 class="text-lg font-semibold text-gray-900">
                Deal Information
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Enter the details for this sales opportunity.
            </p>

        </div>


        <form
            action="{{ route('deals.store') }}"
            method="POST"
            class="p-6"
        >

            @csrf

            <div class="grid gap-6 md:grid-cols-2">

                <!-- DEAL NAME -->
                <div class="md:col-span-2">

                    <label
                        for="name"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Deal Name *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="e.g. Website Redesign"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                </div>


                <!-- CUSTOMER -->
                <div>

                    <label
                        for="customer_id"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Customer
                    </label>

                    <select
                        id="customer_id"
                        name="customer_id"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                        <option value="">
                            No customer selected
                        </option>

                        @foreach ($customers as $customer)

                            <option
                                value="{{ $customer->id }}"
                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}
                            >
                                {{ $customer->name }}

                                @if ($customer->company)
                                    — {{ $customer->company }}
                                @endif

                            </option>

                        @endforeach

                    </select>

                </div>


                <!-- LEAD -->
                <div>

                    <label
                        for="lead_id"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Related Lead
                    </label>

                    <select
                        id="lead_id"
                        name="lead_id"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                        <option value="">
                            No lead selected
                        </option>

                        @foreach ($leads as $lead)

                            <option
                                value="{{ $lead->id }}"
                                {{ old('lead_id') == $lead->id ? 'selected' : '' }}
                            >
                                {{ $lead->name }}

                                @if ($lead->company)
                                    — {{ $lead->company }}
                                @endif

                            </option>

                        @endforeach

                    </select>

                </div>


                <!-- VALUE -->
                <div>

                    <label
                        for="value"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Deal Value *
                    </label>

                    <input
                        type="number"
                        id="value"
                        name="value"
                        value="{{ old('value', 0) }}"
                        min="0"
                        step="0.01"
                        placeholder="e.g. 850000"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                    <p class="mt-1 text-xs text-gray-400">
                        Enter the value in Nigerian Naira.
                    </p>

                </div>


                <!-- STAGE -->
                <div>

                    <label
                        for="stage"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Deal Stage *
                    </label>

                    <select
                        id="stage"
                        name="stage"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                        <option value="new" {{ old('stage', 'new') === 'new' ? 'selected' : '' }}>
                            New
                        </option>

                        <option value="qualified" {{ old('stage') === 'qualified' ? 'selected' : '' }}>
                            Qualified
                        </option>

                        <option value="proposal" {{ old('stage') === 'proposal' ? 'selected' : '' }}>
                            Proposal
                        </option>

                        <option value="negotiation" {{ old('stage') === 'negotiation' ? 'selected' : '' }}>
                            Negotiation
                        </option>

                        <option value="won" {{ old('stage') === 'won' ? 'selected' : '' }}>
                            Won
                        </option>

                        <option value="lost" {{ old('stage') === 'lost' ? 'selected' : '' }}>
                            Lost
                        </option>

                    </select>

                </div>


                <!-- CLOSE DATE -->
                <div>

                    <label
                        for="expected_close_date"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Expected Close Date
                    </label>

                    <input
                        type="date"
                        id="expected_close_date"
                        name="expected_close_date"
                        value="{{ old('expected_close_date') }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                </div>


                <!-- ASSIGNED TO -->
                <div>

                    <label
                        for="assigned_to"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Assigned To
                    </label>

                    <input
                        type="text"
                        id="assigned_to"
                        name="assigned_to"
                        value="{{ old('assigned_to') }}"
                        placeholder="e.g. Michael"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                </div>


                <!-- NOTES -->
                <div class="md:col-span-2">

                    <label
                        for="notes"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Notes
                    </label>

                    <textarea
                        id="notes"
                        name="notes"
                        rows="5"
                        placeholder="Add notes about this deal..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >{{ old('notes') }}</textarea>

                </div>

            </div>


            <!-- BUTTONS -->
            <div class="mt-8 flex flex-col-reverse gap-3 border-t pt-6 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('deals') }}"
                    style="
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        height: 48px;
                        padding: 0 24px;
                        border: 1px solid #d1d5db;
                        border-radius: 8px;
                        background: #ffffff;
                        color: #374151;
                        font-size: 16px;
                        font-weight: 600;
                        text-decoration: none;
                        white-space: nowrap;
                    "
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    style="
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        height: 48px;
                        padding: 0 24px;
                        border: none;
                        border-radius: 8px;
                        background: #4f46e5;
                        color: #ffffff;
                        font-size: 16px;
                        font-weight: 600;
                        cursor: pointer;
                        white-space: nowrap;
                    "
                >
                    Save Deal
                </button>

            </div>

        </form>

    </div>

</div>

@endsection