@extends('layouts.app')

@section('title', 'Add Customer - ClientFlow')

@section('content')

<div class="mx-auto max-w-3xl space-y-8">

    <!-- HEADER -->
    <div>
        <a
            href="{{ route('customers') }}"
            class="text-sm font-medium text-gray-500 hover:text-indigo-600"
        >
            ← Back to Customers
        </a>

        <h1 class="mt-4 text-3xl font-bold text-gray-900">
            Add Customer
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Add a new customer to your ClientFlow CRM.
        </p>
    </div>


    <!-- ERRORS -->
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
                Customer Information
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Enter the customer's details below.
            </p>

        </div>


        <form
            action="{{ route('customers.store') }}"
            method="POST"
            class="p-6"
        >

            @csrf

            <div class="grid gap-6 md:grid-cols-2">

                <!-- NAME -->
                <div class="md:col-span-2">

                    <label
                        for="name"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Full Name *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="e.g. David Johnson"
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
                        value="{{ old('company') }}"
                        placeholder="e.g. Johnson Enterprises"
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
                        value="{{ old('email') }}"
                        placeholder="e.g. david@example.com"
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
                        value="{{ old('phone') }}"
                        placeholder="+234 801 234 5678"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >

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

                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>
                            Inactive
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
                        placeholder="Add notes about this customer..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                    >{{ old('notes') }}</textarea>

                </div>

            </div>


            <!-- BUTTONS -->
            <div class="mt-8 flex flex-col-reverse gap-3 border-t pt-6 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('customers') }}"
                    class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    Save Customer
                </button>

            </div>

        </form>

    </div>

</div>

@endsection