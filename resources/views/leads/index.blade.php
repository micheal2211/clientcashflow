@extends('layouts.app')



@section('title', 'Leads - ClientFlow')



@section('content')



@if (session('success'))

    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">

        {{ session('success') }}

    </div>

@endif


{{-- HEADER --}}
<div style="display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            flex-wrap:wrap;
            margin-bottom:25px;">

    <div>
        <h1 style="font-size:30px; font-weight:700; color:#111827;">
            Leads
        </h1>

        <p style="margin-top:6px; color:#6b7280;">
            Track and manage potential customers throughout your sales process.
        </p>
    </div>

    <a href="{{ route('leads.create') }}"
       style="display:inline-flex;
              align-items:center;
              justify-content:center;
              background-color:#4f46e5;
              color:#ffffff;
              padding:13px 22px;
              border-radius:9px;
              text-decoration:none;
              font-weight:600;
              white-space:nowrap;
              visibility:visible;
              opacity:1;">
        + Add Lead
    </a>

</div>





    <!-- STATISTICS -->

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">



        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">



            <p class="text-sm font-medium text-gray-500">

                Total Leads

            </p>



            <h2 class="mt-2 text-3xl font-bold text-gray-900">

                {{ number_format($totalLeads) }}

            </h2>



            <p class="mt-2 text-sm text-gray-500">

                All leads

            </p>



        </div>





        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">



            <p class="text-sm font-medium text-gray-500">

                New Leads

            </p>



            <h2 class="mt-2 text-3xl font-bold text-gray-900">

                {{ number_format($newLeads) }}

            </h2>



            <p class="mt-2 text-sm text-gray-500">

                Waiting for follow-up

            </p>



        </div>





        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">



            <p class="text-sm font-medium text-gray-500">

                Qualified

            </p>



            <h2 class="mt-2 text-3xl font-bold text-gray-900">

                {{ number_format($qualifiedLeads) }}

            </h2>



            <p class="mt-2 text-sm text-gray-500">

                Sales-ready leads

            </p>



        </div>





        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">



            <p class="text-sm font-medium text-gray-500">

                Converted

            </p>



            <h2 class="mt-2 text-3xl font-bold text-gray-900">

                {{ number_format($convertedLeads) }}

            </h2>



            <p class="mt-2 text-sm text-gray-500">

                Successfully converted

            </p>



        </div>



    </div>





    <!-- PIPELINE VALUE -->

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">



        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">



            <div>

                <h2 class="text-lg font-semibold text-gray-900">

                    Current Pipeline Value

                </h2>



                <p class="mt-1 text-sm text-gray-500">

                    Estimated value of active leads.

                </p>

            </div>



            <div class="text-2xl font-bold text-indigo-600">

                ₦{{ number_format((float) $pipelineValue, 2) }}

            </div>



        </div>



    </div>





    <!-- SEARCH / FILTER -->

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">



        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">



            <div>

                <h2 class="text-lg font-semibold text-gray-900">

                    All Leads

                </h2>



                <p class="mt-1 text-sm text-gray-500">

                    Search and filter your leads.

                </p>

            </div>





            <form

                action="{{ route('leads') }}"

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



                    <option value="new" @selected(request('status') === 'new')>

                        New

                    </option>



                    <option value="contacted" @selected(request('status') === 'contacted')>

                        Contacted

                    </option>



                    <option value="qualified" @selected(request('status') === 'qualified')>

                        Qualified

                    </option>



                    <option value="converted" @selected(request('status') === 'converted')>

                        Converted

                    </option>



                    <option value="lost" @selected(request('status') === 'lost')>

                        Lost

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

                        href="{{ route('leads') }}"

                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"

                    >

                        Clear

                    </a>



                @endif



            </form>



        </div>



    </div>





    <!-- LEADS TABLE -->

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">



        <div class="overflow-x-auto">



            <table class="w-full text-left text-sm">



                <thead class="border-b bg-gray-50">



                    <tr>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Lead

                        </th>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Company

                        </th>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Source

                        </th>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Value

                        </th>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Status

                        </th>



                        <th class="min-w-[220px] whitespace-nowrap px-6 py-4 font-semibold text-gray-500">

                            Action

                        </th>



                    </tr>



                </thead>





                <tbody class="divide-y divide-gray-100">



                    @forelse ($leads as $lead)



                        <tr class="hover:bg-gray-50">



                            <!-- LEAD -->

                            <td class="px-6 py-4">



                                <div class="flex items-center gap-3">



                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-100 font-semibold text-indigo-600">

                                        {{ strtoupper(substr($lead->name, 0, 1)) }}

                                    </div>



                                    <div>



                                        <p class="font-semibold text-gray-900">

                                            {{ $lead->name }}

                                        </p>



                                        <p class="text-xs text-gray-500">

                                            {{ $lead->email }}

                                        </p>



                                    </div>



                                </div>



                            </td>





                            <!-- COMPANY -->

                            <td class="px-6 py-4 text-gray-600">

                                {{ $lead->company ?: '—' }}

                            </td>





                            <!-- SOURCE -->

                            <td class="px-6 py-4 text-gray-600">

                                {{ $lead->source ?: '—' }}

                            </td>





                            <!-- VALUE -->

                            <td class="px-6 py-4 font-semibold text-gray-900">

                                ₦{{ number_format((float) $lead->value, 2) }}

                            </td>





                            <!-- STATUS -->

                            <td class="px-6 py-4">



                                @if ($lead->status === 'new')



                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">

                                        New

                                    </span>



                                @elseif ($lead->status === 'contacted')



                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">

                                        Contacted

                                    </span>



                                @elseif ($lead->status === 'qualified')



                                    <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">

                                        Qualified

                                    </span>



                                @elseif ($lead->status === 'converted')



                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">

                                        Converted

                                    </span>



                                @else



                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">

                                        Lost

                                    </span>



                                @endif



                            </td>





                            <!-- ACTIONS -->

                            <td class="whitespace-nowrap px-6 py-4">



                                <div class="flex flex-nowrap items-center gap-2">



                                    <a

                                        href="{{ route('leads.show', $lead) }}"

                                        class="inline-flex shrink-0 items-center justify-center rounded-lg bg-gray-50 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100"

                                    >

                                        View

                                    </a>





                                    @if (in_array(auth()->user()->role, ['owner', 'manager'], true))
<a

                                        href="{{ route('leads.edit', $lead) }}"

                                        class="inline-flex shrink-0 items-center justify-center rounded-lg bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-600 hover:bg-indigo-100"

                                    >

                                        Edit

                                    </a>





                                    <form

                                        action="{{ route('leads.destroy', $lead) }}"

                                        method="POST"

                                        class="m-0 shrink-0"

                                        onsubmit="return confirm('Are you sure you want to delete this lead?');"

                                    >



                                        @csrf

                                        @method('DELETE')



                                        <button

                                            type="submit"

                                            class="inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-100"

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



                            <td colspan="6" class="px-6 py-16 text-center">



                                <div class="flex flex-col items-center">



                                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-2xl">

                                        🎯

                                    </div>



                                    <h3 class="mt-4 text-sm font-semibold text-gray-900">

                                        No leads found

                                    </h3>



                                    <p class="mt-1 text-sm text-gray-500">

                                        Try another search or add a new lead.

                                    </p>



                                    <a

                                        href="{{ route('leads.create') }}"

                                        class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"

                                    >

                                        + Add Lead

                                    </a>



                                </div>



                            </td>



                        </tr>



                    @endforelse



                </tbody>



            </table>



        </div>





        <!-- PAGINATION -->

        @if ($leads->hasPages())



            <div class="border-t px-6 py-4">

                {{ $leads->links() }}

            </div>



        @endif



    </div>



</div>



@endsection
