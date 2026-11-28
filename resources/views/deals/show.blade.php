@extends('layouts.app')

@section('title', $deal->name . ' - Deal Details')

@section('content')

<div class="space-y-8">

    <!-- BACK -->
    <div>
        <a
            href="{{ route('deals') }}"
            class="text-sm font-medium text-gray-500 hover:text-indigo-600"
        >
            ← Back to Deals
        </a>
    </div>


    <!-- DEAL HEADER -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">

            <div class="flex items-center gap-5">

                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-2xl font-bold text-indigo-600">
                    💼
                </div>

                <div>

                    <div class="flex flex-wrap items-center gap-3">

                        <h1 class="text-3xl font-bold text-gray-900">
                            {{ $deal->name }}
                        </h1>

                        @php
                            $stageClasses = [
                                'new' => 'bg-gray-100 text-gray-700',
                                'qualified' => 'bg-blue-100 text-blue-700',
                                'proposal' => 'bg-purple-100 text-purple-700',
                                'negotiation' => 'bg-yellow-100 text-yellow-700',
                                'won' => 'bg-green-100 text-green-700',
                                'lost' => 'bg-red-100 text-red-700',
                            ];
                        @endphp

                        <span
                            class="rounded-full px-3 py-1 text-xs font-semibold {{ $stageClasses[$deal->stage] ?? 'bg-gray-100 text-gray-700' }}"
                        >
                            {{ ucfirst($deal->stage) }}
                        </span>

                    </div>

                    <p class="mt-2 text-sm text-gray-500">
                        {{ $deal->customer?->name ?? 'No customer linked' }}
                    </p>

                </div>

            </div>


            <!-- ACTIONS -->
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
                    href="{{ route('deals.edit', ['deal' => $deal->id]) }}"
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
                    action="{{ route('deals.destroy', ['deal' => $deal->id]) }}"
                    method="POST"
                    style="margin: 0; padding: 0;"
                    onsubmit="return confirm('Are you sure you want to delete this deal?');"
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


    <!-- DEAL OVERVIEW -->
    <div class="grid gap-6 lg:grid-cols-3">

        <!-- INFORMATION -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">

            <h2 class="text-lg font-semibold text-gray-900">
                Deal Information
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Details about this sales opportunity.
            </p>


            <div class="mt-6 grid gap-6 sm:grid-cols-2">

                <!-- DEAL NAME -->
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Deal Name
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">
                        {{ $deal->name }}
                    </p>

                </div>


                <!-- VALUE -->
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Deal Value
                    </p>

                    <p class="mt-2 text-lg font-bold text-gray-900">
                        ₦{{ number_format((float) $deal->value, 2) }}
                    </p>

                </div>


                <!-- STAGE -->
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Current Stage
                    </p>

                    <p class="mt-2 text-sm font-semibold capitalize text-gray-900">
                        {{ $deal->stage }}
                    </p>

                </div>


                <!-- CLOSE DATE -->
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Expected Close
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">

                        @if ($deal->expected_close_date)
                            {{ $deal->expected_close_date->format('M d, Y') }}
                        @else
                            Not set
                        @endif

                    </p>

                </div>


                <!-- ASSIGNED TO -->
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Assigned To
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">
                        {{ $deal->assigned_to ?: 'Not assigned' }}
                    </p>

                </div>


                <!-- DEAL ID -->
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Deal ID
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">
                        #{{ $deal->id }}
                    </p>

                </div>

            </div>

        </div>


        <!-- SUMMARY -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <h2 class="text-lg font-semibold text-gray-900">
                Deal Summary
            </h2>

            <div class="mt-6 space-y-5">

                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Customer
                    </p>

                    <p class="mt-2 font-semibold text-gray-900">
                        {{ $deal->customer?->name ?? 'Not linked' }}
                    </p>

                </div>


                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Related Lead
                    </p>

                    <p class="mt-2 font-semibold text-gray-900">
                        {{ $deal->lead?->name ?? 'Not linked' }}
                    </p>

                </div>


                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Created
                    </p>

                    <p class="mt-2 text-sm text-gray-700">
                        {{ $deal->created_at->format('M d, Y h:i A') }}
                    </p>

                </div>


                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Last Updated
                    </p>

                    <p class="mt-2 text-sm text-gray-700">
                        {{ $deal->updated_at->format('M d, Y h:i A') }}
                    </p>

                </div>

            </div>

        </div>

    </div>


    <!-- CUSTOMER -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-gray-900">
            Customer
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Customer associated with this deal.
        </p>


        <div class="mt-5">

            @if ($deal->customer)

                <div class="flex flex-col gap-4 rounded-lg border border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>

                        <p class="font-semibold text-gray-900">
                            {{ $deal->customer->name }}
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $deal->customer->company ?: 'No company' }}
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $deal->customer->email }}
                        </p>

                    </div>

                    <a
                        href="{{ route('customers.show', $deal->customer) }}"
                        class="inline-flex rounded-lg bg-indigo-50 px-4 py-2.5 text-sm font-semibold text-indigo-600 hover:bg-indigo-100"
                    >
                        View Customer
                    </a>

                </div>

            @else

                <p class="text-sm text-gray-400">
                    No customer has been linked to this deal.
                </p>

            @endif

        </div>

    </div>


    <!-- RELATED LEAD -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-gray-900">
            Related Lead
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Lead connected to this deal.
        </p>


        <div class="mt-5">

            @if ($deal->lead)

                <div class="flex flex-col gap-4 rounded-lg border border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>

                        <p class="font-semibold text-gray-900">
                            {{ $deal->lead->name }}
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $deal->lead->company ?: 'No company' }}
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $deal->lead->email }}
                        </p>

                    </div>

                    <a
                        href="{{ route('leads.show', $deal->lead) }}"
                        class="inline-flex rounded-lg bg-indigo-50 px-4 py-2.5 text-sm font-semibold text-indigo-600 hover:bg-indigo-100"
                    >
                        View Lead
                    </a>

                </div>

            @else

                <p class="text-sm text-gray-400">
                    No lead has been linked to this deal.
                </p>

            @endif

        </div>

    </div>


    <!-- NOTES -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-gray-900">
            Notes
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Additional information about this deal.
        </p>


        <div class="mt-5">

            @if ($deal->notes)

                <p class="whitespace-pre-line text-sm leading-7 text-gray-600">
                    {{ $deal->notes }}
                </p>

            @else

                <p class="text-sm text-gray-400">
                    No notes have been added.
                </p>

            @endif

        </div>

    </div>


    <!-- DEAL TIMELINE -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-gray-900">
            Deal Activity
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Activity associated with this deal.
        </p>


        <div class="mt-6 flex gap-4">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                ✓
            </div>

            <div>

                <p class="text-sm font-semibold text-gray-900">
                    Deal created
                </p>

                <p class="mt-1 text-sm text-gray-500">
                    {{ $deal->name }} was added to the sales pipeline.
                </p>

                <p class="mt-2 text-xs text-gray-400">
                    {{ $deal->created_at->format('M d, Y h:i A') }}
                </p>

            </div>

        </div>

    </div>

</div>

@endsection