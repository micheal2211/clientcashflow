@extends('layouts.app')

@section('title', $lead->name . ' - Lead Details')

@section('content')

<div class="space-y-8">

    <!-- BACK -->
    <div>
        <a
            href="{{ route('leads') }}"
            class="text-sm font-medium text-gray-500 hover:text-indigo-600"
        >
            ← Back to Leads
        </a>
    </div>


    <!-- LEAD HEADER -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

            <div class="flex items-center gap-5">

                <!-- AVATAR -->
                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-2xl font-bold text-indigo-600">
                    {{ strtoupper(substr($lead->name, 0, 1)) }}
                </div>

                <div>

                    <div class="flex flex-wrap items-center gap-3">

                        <h1 class="text-3xl font-bold text-gray-900">
                            {{ $lead->name }}
                        </h1>

                        @php
                            $statusClasses = [
                                'new' => 'bg-gray-100 text-gray-700',
                                'contacted' => 'bg-blue-100 text-blue-700',
                                'qualified' => 'bg-yellow-100 text-yellow-700',
                                'converted' => 'bg-green-100 text-green-700',
                                'lost' => 'bg-red-100 text-red-700',
                            ];
                        @endphp

                        <span
                            class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$lead->status] ?? 'bg-gray-100 text-gray-700' }}"
                        >
                            {{ ucfirst($lead->status) }}
                        </span>

                    </div>

                    <p class="mt-2 text-sm text-gray-500">
                        {{ $lead->company ?: 'No company specified' }}
                    </p>

                </div>

            </div>


            <!-- ACTIONS -->
            <!-- ACTION BUTTONS -->
<div
    style="
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: nowrap;
    "
>

    <!-- EDIT -->
    <a
        href="{{ route('leads.edit', ['lead' => $lead->id]) }}"
        style="
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 44px;
            padding: 0 22px;
            border-radius: 8px;
            background: #4f46e5;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        "
    >
        Edit
    </a>


    <!-- DELETE -->
    <form
        action="{{ route('leads.destroy', ['lead' => $lead->id]) }}"
        method="POST"
        style="margin: 0; padding: 0;"
        onsubmit="return confirm('Are you sure you want to delete this lead?');"
    >

        @csrf
        @method('DELETE')

        <button
            type="submit"
            style="
                display: inline-flex;
                align-items: center;
                justify-content: center;
                height: 44px;
                padding: 0 22px;
                border: none;
                border-radius: 8px;
                background: #fef2f2;
                color: #dc2626;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                white-space: nowrap;
            "
        >
            Delete
        </button>

    </form>

</div>

        </div>

    </div>


    <!-- LEAD INFORMATION -->
    <div class="grid gap-6 lg:grid-cols-3">

        <!-- CONTACT INFORMATION -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">

            <h2 class="text-lg font-semibold text-gray-900">
                Lead Information
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Contact and sales information for this lead.
            </p>


            <div class="mt-6 grid gap-6 sm:grid-cols-2">

                <!-- NAME -->
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Full Name
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">
                        {{ $lead->name }}
                    </p>

                </div>


                <!-- COMPANY -->
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Company
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">
                        {{ $lead->company ?: 'Not provided' }}
                    </p>

                </div>


                <!-- EMAIL -->
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Email
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">
                        {{ $lead->email }}
                    </p>

                </div>


                <!-- PHONE -->
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Phone
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">
                        {{ $lead->phone ?: 'Not provided' }}
                    </p>

                </div>


                <!-- SOURCE -->
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Lead Source
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">
                        {{ $lead->source ?: 'Not specified' }}
                    </p>

                </div>


                <!-- VALUE -->
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Estimated Value
                    </p>

                    <p class="mt-2 text-lg font-bold text-gray-900">
                        ₦{{ number_format((float) $lead->value, 2) }}
                    </p>

                </div>

            </div>

        </div>


        <!-- SUMMARY -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <h2 class="text-lg font-semibold text-gray-900">
                Lead Summary
            </h2>


            <div class="mt-6 space-y-5">

                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Status
                    </p>

                    <p class="mt-2 font-semibold capitalize text-gray-900">
                        {{ $lead->status }}
                    </p>

                </div>


                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Lead ID
                    </p>

                    <p class="mt-2 font-semibold text-gray-900">
                        #{{ $lead->id }}
                    </p>

                </div>


                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Customer
                    </p>

                    <p class="mt-2 font-semibold text-gray-900">
                        {{ $lead->customer?->name ?? 'Not linked' }}
                    </p>

                </div>


                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Created
                    </p>

                    <p class="mt-2 text-sm text-gray-700">
                        {{ $lead->created_at->format('M d, Y h:i A') }}
                    </p>

                </div>

            </div>

        </div>

    </div>


    <!-- NOTES -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-gray-900">
            Notes
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Additional information about this lead.
        </p>


        <div class="mt-5">

            @if ($lead->notes)

                <p class="whitespace-pre-line text-sm leading-7 text-gray-600">
                    {{ $lead->notes }}
                </p>

            @else

                <p class="text-sm text-gray-400">
                    No notes have been added.
                </p>

            @endif

        </div>

    </div>


    <!-- LINKED CUSTOMER -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-gray-900">
            Linked Customer
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Customer associated with this lead.
        </p>


        <div class="mt-5">

            @if ($lead->customer)

                <div class="flex items-center justify-between rounded-lg border border-gray-200 p-4">

                    <div>

                        <p class="font-semibold text-gray-900">
                            {{ $lead->customer->name }}
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $lead->customer->company ?: 'No company' }}
                        </p>

                    </div>


                    <a
                        href="{{ route('customers.show', $lead->customer) }}"
                        class="rounded-lg bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-600 hover:bg-indigo-100"
                    >
                        View Customer
                    </a>

                </div>

            @else

                <p class="text-sm text-gray-400">
                    This lead is not linked to an existing customer.
                </p>

            @endif

        </div>

    </div>


    <!-- ACTIVITY -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-gray-900">
            Lead Activity
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Basic activity information for this lead.
        </p>


        <div class="mt-6 flex gap-4">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                ✓
            </div>

            <div>

                <p class="text-sm font-semibold text-gray-900">
                    Lead created
                </p>

                <p class="mt-1 text-sm text-gray-500">
                    {{ $lead->name }} was added to your sales pipeline.
                </p>

                <p class="mt-2 text-xs text-gray-400">
                    {{ $lead->created_at->format('M d, Y h:i A') }}
                </p>

            </div>

        </div>

    </div>

</div>

@endsection