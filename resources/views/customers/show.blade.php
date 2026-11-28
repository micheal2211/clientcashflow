@extends('layouts.app')

@section('title', 'Customer Details - ClientFlow')

@section('content')

<div class="space-y-6">

    <!-- BACK -->
    <a
        href="{{ route('customers') }}"
        class="inline-flex text-sm font-medium text-gray-500 hover:text-indigo-600"
    >
        ← Back to Customers
    </a>


    <!-- CUSTOMER HEADER -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

            <div class="flex items-center gap-4">

                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-indigo-100 text-xl font-bold text-indigo-600">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>

                <div>

                    <h1 class="text-2xl font-bold text-gray-900">
                        {{ $customer->name }}
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        {{ $customer->company ?? 'No company' }}
                    </p>

                </div>

            </div>


           <!-- ACTIONS -->

           <!-- ACTION BUTTONS -->
<div style="display: flex; align-items: center; gap: 12px;">

    <!-- EDIT -->
    <a
        href="{{ route('customers.edit', ['customer' => $customer->id]) }}"
        style="
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 20px;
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
        action="{{ route('customers.destroy', ['customer' => $customer->id]) }}"
        method="POST"
        style="margin: 0;"
        onsubmit="return confirm('Are you sure you want to delete this customer?');"
    >

        @csrf
        @method('DELETE')

        <button
            type="submit"
            style="
                display: inline-flex;
                align-items: center;
                justify-content: center;
                height: 40px;
                padding: 0 20px;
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


    <!-- CUSTOMER INFORMATION -->
    <div class="grid gap-6 lg:grid-cols-3">

        <!-- CONTACT -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">

            <h2 class="text-lg font-semibold text-gray-900">
                Customer Information
            </h2>

            <div class="mt-6 grid gap-6 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-medium uppercase text-gray-400">
                        Full Name
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">
                        {{ $customer->name }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase text-gray-400">
                        Company
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">
                        {{ $customer->company ?: 'Not provided' }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase text-gray-400">
                        Email
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">
                        {{ $customer->email }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase text-gray-400">
                        Phone
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-900">
                        {{ $customer->phone ?: 'Not provided' }}
                    </p>
                </div>

            </div>

        </div>


        <!-- STATUS -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <h2 class="text-lg font-semibold text-gray-900">
                Account Status
            </h2>

            <div class="mt-6">

                @if ($customer->status === 'active')

                    <span class="rounded-full bg-green-100 px-3 py-1.5 text-sm font-semibold text-green-700">
                        Active
                    </span>

                @elseif ($customer->status === 'pending')

                    <span class="rounded-full bg-yellow-100 px-3 py-1.5 text-sm font-semibold text-yellow-700">
                        Pending
                    </span>

                @else

                    <span class="rounded-full bg-gray-100 px-3 py-1.5 text-sm font-semibold text-gray-700">
                        Inactive
                    </span>

                @endif

            </div>

            <div class="mt-6 border-t pt-5">

                <p class="text-xs font-medium uppercase text-gray-400">
                    Customer ID
                </p>

                <p class="mt-2 text-sm font-semibold text-gray-900">
                    #{{ $customer->id }}
                </p>

            </div>

        </div>

    </div>


    <!-- NOTES -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-gray-900">
            Notes
        </h2>

        <div class="mt-4">

            @if ($customer->notes)

                <p class="whitespace-pre-line text-sm leading-7 text-gray-600">
                    {{ $customer->notes }}
                </p>

            @else

                <p class="text-sm text-gray-400">
                    No notes have been added.
                </p>

            @endif

        </div>

    </div>


    <!-- CUSTOMER DATES -->
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-gray-900">
            Account Activity
        </h2>

        <div class="mt-5 grid gap-6 sm:grid-cols-2">

            <div>

                <p class="text-xs font-medium uppercase text-gray-400">
                    Created
                </p>

                <p class="mt-2 text-sm text-gray-700">
                    {{ $customer->created_at->format('M d, Y h:i A') }}
                </p>

            </div>


            <div>

                <p class="text-xs font-medium uppercase text-gray-400">
                    Last Updated
                </p>

                <p class="mt-2 text-sm text-gray-700">
                    {{ $customer->updated_at->format('M d, Y h:i A') }}
                </p>

            </div>

        </div>

    </div>

</div>

@endsection