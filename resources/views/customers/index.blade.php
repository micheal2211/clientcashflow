@extends('layouts.app')



@section('title', 'Customers - ClientFlow')



@section('content')



@if (session('success'))

    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">

        {{ session('success') }}

    </div>

@endif



<div class="space-y-8">



    <!-- HEADER -->

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">



        <div>

            <h1 class="text-3xl font-bold text-gray-900">

                Customers

            </h1>



            <p class="mt-1 text-sm text-gray-500">

                Manage your customer relationships and information.

            </p>

        </div>



        <a href="{{ route('customers.create') }}"

   style="display:inline-block;

          background:#2563eb;

          color:white;

          padding:12px 20px;

          border-radius:8px;

          text-decoration:none;

          font-weight:600;">

    + Add Customer

</a>



    </div>





    <!-- STATISTICS -->

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">



        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">



            <p class="text-sm font-medium text-gray-500">

                Total Customers

            </p>



            <h2 class="mt-2 text-3xl font-bold text-gray-900">

                {{ number_format($totalCustomers) }}

            </h2>



            <p class="mt-2 text-sm text-green-600">

                ↑ 12.5% this month

            </p>



        </div>





        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">



            <p class="text-sm font-medium text-gray-500">

                Active Customers

            </p>



            <h2 class="mt-2 text-3xl font-bold text-gray-900">

                {{ number_format($activeCustomers) }}

            </h2>



            <p class="mt-2 text-sm text-green-600">

                ↑ 8.4% this month

            </p>



        </div>





        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">



            <p class="text-sm font-medium text-gray-500">

                Added this month

            </p>



            <h2 class="mt-2 text-3xl font-bold text-gray-900">

                {{ number_format($newCustomers) }}

            </h2>



            <p class="mt-2 text-sm text-green-600">

                ↑ 14.2% this month

            </p>



        </div>





        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">



            <p class="text-sm font-medium text-gray-500">

                Current inactive accounts

            </p>



            <h2 class="mt-2 text-3xl font-bold text-gray-900">

                {{ number_format($inactiveCustomers) }}

            </h2>



            <p class="mt-2 text-sm text-red-600">

                ↓ 3.2% this month

            </p>



        </div>



    </div>





    <!-- CUSTOMER TABLE -->

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">



        <!-- TABLE HEADER -->

        <div class="border-b p-6">



            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">



                <div>

                    <h2 class="text-lg font-semibold text-gray-900">

                        All Customers

                    </h2>



                    <p class="mt-1 text-sm text-gray-500">

                        Search and manage your customers.

                    </p>

                </div>





                <!-- SEARCH / FILTER -->

                <form

                    action="{{ route('customers') }}"

                    method="GET"

                    class="flex flex-col gap-3 sm:flex-row"

                >



                    <input

                        type="text"

                        name="search"

                        value="{{ request('search') }}"

                        placeholder="Search name, company or email..."

                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 sm:w-80"

                    >





                    <select

                        name="status"

                        class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"

                    >



                        <option value="">

                            All Status

                        </option>



                        <option

                            value="active"

                            @selected(request('status') === 'active')

                        >

                            Active

                        </option>



                        <option

                            value="pending"

                            @selected(request('status') === 'pending')

                        >

                            Pending

                        </option>



                        <option

                            value="inactive"

                            @selected(request('status') === 'inactive')

                        >

                            Inactive

                        </option>



                    </select>





                    <button

                        type="submit"

                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"

                    >

                        Search

                    </button>





                    @if (request('search') || request('status'))



                        <a

                            href="{{ route('customers') }}"

                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"

                        >

                            Clear

                        </a>



                    @endif



                </form>



            </div>



        </div>





        <!-- TABLE -->

        <div class="overflow-x-auto">



            <table class="w-full text-left text-sm">



                <thead class="border-b bg-gray-50">



                    <tr>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Customer

                        </th>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Company

                        </th>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Email

                        </th>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Status

                        </th>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Action

                        </th>



                    </tr>



                </thead>





                <tbody class="divide-y divide-gray-100">



                    @forelse ($customers as $customer)



                        <tr class="hover:bg-gray-50">



                            <!-- CUSTOMER -->

                            <td class="px-6 py-4">



                                <div class="flex items-center gap-3">



                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 font-semibold text-indigo-600">

                                        {{ strtoupper(substr($customer->name, 0, 1)) }}

                                    </div>



                                    <div>



                                        <p class="font-semibold text-gray-900">

                                            {{ $customer->name }}

                                        </p>



                                        <p class="text-xs text-gray-500">

                                            {{ $customer->phone ?: 'No phone number' }}

                                        </p>



                                    </div>



                                </div>



                            </td>





                            <!-- COMPANY -->

                            <td class="px-6 py-4 text-gray-600">

                                {{ $customer->company ?: '—' }}

                            </td>





                            <!-- EMAIL -->

                            <td class="px-6 py-4 text-gray-600">

                                {{ $customer->email }}

                            </td>





                            <!-- STATUS -->

                            <td class="px-6 py-4">



                                <span

                                    class="rounded-full px-3 py-1 text-xs font-semibold

                                    {{ $customer->status === 'active'

                                        ? 'bg-green-100 text-green-700'

                                        : ($customer->status === 'pending'

                                            ? 'bg-yellow-100 text-yellow-700'

                                            : 'bg-gray-100 text-gray-700') }}"

                                >

                                    {{ ucfirst($customer->status) }}

                                </span>



                            </td>





                            <!-- ACTIONS -->

                            <!-- ACTIONS -->

<td class="whitespace-nowrap px-6 py-4">



    <div class="flex flex-nowrap items-center gap-2">



        <!-- VIEW -->

        <a

            href="{{ route('customers.show', $customer) }}"

            class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-lg bg-gray-50 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100"

        >

            View

        </a>





        @if (in_array(auth()->user()->role ?? '', ['owner', 'manager'], true))

        <!-- EDIT -->

        <a

            href="{{ route('customers.edit', $customer) }}"

            class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-lg bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-600 hover:bg-indigo-100"

        >

            Edit

        </a>





        <!-- DELETE -->

        <form

            action="{{ route('customers.destroy', $customer) }}"

            method="POST"

            class="m-0 shrink-0"

            onsubmit="return confirm('Are you sure you want to delete this customer?');"

        >



            @csrf

            @method('DELETE')



            <button

                type="submit"

                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-100"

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



                            <td

                                colspan="5"

                                class="px-6 py-16 text-center"

                            >



                                <div class="flex flex-col items-center">



                                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-2xl">

                                        👥

                                    </div>



                                    <h3 class="mt-4 text-sm font-semibold text-gray-900">

                                        {{ request('search') || request('status') ? 'No customers found' : 'No customers yet' }}

                                    </h3>



                                    <p class="mt-1 text-sm text-gray-500">

                                        {{ request('search') || request('status')

                                            ? 'Try changing your search or filter.'

                                            : 'Add your first customer to get started.' }}

                                    </p>



                                    @if (!request('search') && !request('status'))



                                        <a

                                            href="{{ route('customers.create') }}"

                                            class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"

                                        >

                                            + Add Customer

                                        </a>



                                    @endif



                                </div>



                            </td>



                        </tr>



                    @endforelse



                </tbody>



            </table>



        </div>





        <!-- PAGINATION -->

        <div class="border-t px-6 py-4">



            {{ $customers->links() }}



        </div>



    </div>



</div>



@endsection