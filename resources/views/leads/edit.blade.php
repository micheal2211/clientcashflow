@extends('layouts.app')

@section('title', 'Edit Lead - ClientFlow')

@section('content')

<div class="mx-auto max-w-3xl space-y-8">

    <!-- HEADER -->
    <div>

        <a
            href="{{ route('leads.show', $lead) }}"
            class="text-sm font-medium text-gray-500 hover:text-indigo-600"
        >
            ← Back to Lead
        </a>

        <h1 class="mt-4 text-3xl font-bold text-gray-900">
            Edit Lead
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Update the information for {{ $lead->name }}.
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
                Lead Information
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Update the lead's details below.
            </p>

        </div>


        <form
            action="{{ route('leads.update', $lead) }}"
            method="POST"
            class="p-6"
        >

            @csrf
            @method('PUT')

            <div class="grid gap-6 md:grid-cols-2">

                <!-- EXISTING CUSTOMER -->
                <div class="md:col-span-2">

                    <label
                        for="customer_id"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Existing Customer
                    </label>

                    <select
                        id="customer_id"
                        name="customer_id"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                        <option value="">
                            No existing customer
                        </option>

                        @foreach ($customers as $customer)

                            <option
                                value="{{ $customer->id }}"
                                {{ old('customer_id', $lead->customer_id) == $customer->id ? 'selected' : '' }}
                            >
                                {{ $customer->name }}

                                @if ($customer->company)
                                    — {{ $customer->company }}
                                @endif

                            </option>

                        @endforeach

                    </select>

                </div>


                <!-- NAME -->
                <div>

                    <label
                        for="name"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Lead Name *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $lead->name) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                </div>


                <!-- COMPANY -->
                <div>

                    <label
                        for="company"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Company
                    </label>

                    <input
                        type="text"
                        id="company"
                        name="company"
                        value="{{ old('company', $lead->company) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                </div>


                <!-- EMAIL -->
                <div>

                    <label
                        for="email"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Email Address *
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $lead->email) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                </div>


                <!-- PHONE -->
                <div>

                    <label
                        for="phone"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Phone Number
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $lead->phone) }}"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                </div>


                <!-- VALUE -->
                <div>

                    <label
                        for="value"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Estimated Value *
                    </label>

                    <input
                        type="number"
                        id="value"
                        name="value"
                        value="{{ old('value', $lead->value) }}"
                        min="0"
                        step="0.01"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                </div>


                <!-- SOURCE -->
                <div>

                    <label
                        for="source"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Lead Source
                    </label>

                    <select
                        id="source"
                        name="source"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                        <option value="">
                            Select source
                        </option>

                        <option value="Website" {{ old('source', $lead->source) === 'Website' ? 'selected' : '' }}>
                            Website
                        </option>

                        <option value="LinkedIn" {{ old('source', $lead->source) === 'LinkedIn' ? 'selected' : '' }}>
                            LinkedIn
                        </option>

                        <option value="Referral" {{ old('source', $lead->source) === 'Referral' ? 'selected' : '' }}>
                            Referral
                        </option>

                        <option value="Social Media" {{ old('source', $lead->source) === 'Social Media' ? 'selected' : '' }}>
                            Social Media
                        </option>

                        <option value="Cold Call" {{ old('source', $lead->source) === 'Cold Call' ? 'selected' : '' }}>
                            Cold Call
                        </option>

                        <option value="Other" {{ old('source', $lead->source) === 'Other' ? 'selected' : '' }}>
                            Other
                        </option>

                    </select>

                </div>


                <!-- STATUS -->
                <div>

                    <label
                        for="status"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Status *
                    </label>

                    <select
                        id="status"
                        name="status"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

                        <option value="new" {{ old('status', $lead->status) === 'new' ? 'selected' : '' }}>
                            New
                        </option>

                        <option value="contacted" {{ old('status', $lead->status) === 'contacted' ? 'selected' : '' }}>
                            Contacted
                        </option>

                        <option value="qualified" {{ old('status', $lead->status) === 'qualified' ? 'selected' : '' }}>
                            Qualified
                        </option>

                        <option value="converted" {{ old('status', $lead->status) === 'converted' ? 'selected' : '' }}>
                            Converted
                        </option>

                        <option value="lost" {{ old('status', $lead->status) === 'lost' ? 'selected' : '' }}>
                            Lost
                        </option>

                    </select>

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
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >{{ old('notes', $lead->notes) }}</textarea>

                </div>

            </div>


            <!-- BUTTONS -->
            <div class="mt-8 flex flex-wrap justify-end gap-3 border-t pt-6">

                <a
                    href="{{ route('leads.show', $lead) }}"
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
                    "
                >
                    Update Lead
                </button>

            </div>

        </form>

    </div>

</div>

@endsection