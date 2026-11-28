@extends('layouts.app')



@section('title', 'Deals - ClientFlow')



@section('content')

@php
    $canManageDeals = in_array(auth()->user()?->role, ['owner', 'manager'], true);
@endphp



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

            Deals

        </h1>



        <p style="margin-top:6px; color:#6b7280;">

            Track your sales opportunities and manage your pipeline.

        </p>

    </div>



    <a href="{{ route('deals.create') }}"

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

        + Add Deal

    </a>



</div>





    <!-- STATISTICS -->

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">



        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <p class="text-sm font-medium text-gray-500">

                Total Deals

            </p>



            <h2 class="mt-2 text-3xl font-bold text-gray-900">

                {{ number_format($totalDeals) }}

            </h2>



            <p class="mt-2 text-sm text-gray-500">

                All deals

            </p>

        </div>





        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <p class="text-sm font-medium text-gray-500">

                Pipeline Value

            </p>



            <h2 class="mt-2 text-3xl font-bold text-gray-900">

                ₦{{ number_format((float) $pipelineValue, 2) }}

            </h2>



            <p class="mt-2 text-sm text-gray-500">

                Active opportunities

            </p>

        </div>





        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <p class="text-sm font-medium text-gray-500">

                Won Deals

            </p>



            <h2 class="mt-2 text-3xl font-bold text-gray-900">

                {{ number_format($wonDeals) }}

            </h2>



            <p class="mt-2 text-sm text-green-600">

                Successfully closed

            </p>

        </div>





        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

            <p class="text-sm font-medium text-gray-500">

                Win Rate

            </p>



            <h2 class="mt-2 text-3xl font-bold text-gray-900">

                {{ $winRate }}%

            </h2>



            <p class="mt-2 text-sm text-gray-500">

                Current conversion

            </p>

        </div>



    </div>





    <!-- SALES PIPELINE -->

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">



        <div class="mb-6">



            <h2 class="text-lg font-semibold text-gray-900">

                Sales Pipeline

            </h2>



            <p class="mt-1 text-sm text-gray-500">

                Track deals through each stage.

            </p>



        </div>





        <div class="overflow-x-auto">



            <div class="grid min-w-[1100px] grid-cols-6 gap-4">



                @php

                    $stages = [

                        'new' => [

                            'label' => 'New',

                            'bg' => 'bg-gray-50',

                            'badge' => 'bg-gray-200 text-gray-700',

                        ],

                        'qualified' => [

                            'label' => 'Qualified',

                            'bg' => 'bg-blue-50',

                            'badge' => 'bg-blue-100 text-blue-700',

                        ],

                        'proposal' => [

                            'label' => 'Proposal',

                            'bg' => 'bg-purple-50',

                            'badge' => 'bg-purple-100 text-purple-700',

                        ],

                        'negotiation' => [

                            'label' => 'Negotiation',

                            'bg' => 'bg-yellow-50',

                            'badge' => 'bg-yellow-100 text-yellow-700',

                        ],

                        'won' => [

                            'label' => 'Won',

                            'bg' => 'bg-green-50',

                            'badge' => 'bg-green-100 text-green-700',

                        ],

                        'lost' => [

                            'label' => 'Lost',

                            'bg' => 'bg-red-50',

                            'badge' => 'bg-red-100 text-red-700',

                        ],

                    ];

                @endphp





                @foreach ($stages as $stageKey => $stage)



                    @php

                        $stageDeals = $pipelineDeals->where('stage', $stageKey);

                        $stageValue = $stageDeals->sum('value');

                    @endphp



                    <div class="{{ $stage['bg'] }} min-h-[360px] rounded-xl p-4">



                        <!-- STAGE HEADER -->

                        <div class="mb-4">



                            <div class="flex items-center justify-between">



                                <h3 class="font-semibold text-gray-900">

                                    {{ $stage['label'] }}

                                </h3>



                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $stage['badge'] }}">

                                    {{ $stageDeals->count() }}

                                </span>



                            </div>



                            <p class="mt-2 text-xs text-gray-500">

                                ₦{{ number_format((float) $stageValue, 2) }}

                            </p>



                        </div>





                        <!-- DEAL CARDS -->

                        <div class="space-y-3">



                            @forelse ($stageDeals as $deal)



                                <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">



                                    <div class="flex items-start justify-between gap-2">



                                        <h4 class="font-semibold text-gray-900">

                                            {{ $deal->name }}

                                        </h4>



                                    </div>





                                    <p class="mt-1 text-xs text-gray-500">

                                        {{ $deal->customer?->name ?? 'No customer' }}

                                    </p>





                                    <p class="mt-3 font-bold text-gray-900">

                                        ₦{{ number_format((float) $deal->value, 2) }}

                                    </p>





                                    @if ($deal->expected_close_date)



                                        <p class="mt-2 text-xs text-gray-400">

                                            Close:

                                            {{ $deal->expected_close_date->format('M d, Y') }}

                                        </p>



                                    @endif





                                    <div class="mt-4 flex items-center gap-2">



                                        <a

                                            href="{{ route('deals.show', $deal) }}"

                                            class="text-xs font-semibold text-gray-600 hover:text-gray-900"

                                        >

                                            View

                                        </a>



                                        @if ($canManageDeals)
<span class="text-gray-300">

                                            |

                                        </span>



                                        <a

                                            href="{{ route('deals.edit', $deal) }}"

                                            class="text-xs font-semibold text-indigo-600 hover:text-indigo-800"

                                        >

                                            Edit

                                        </a>
@endif



                                    </div>



                                </div>



                            @empty



                                <div class="rounded-lg border border-dashed border-gray-300 bg-white/50 p-6 text-center">



                                    <p class="text-xs text-gray-400">

                                        No deals

                                    </p>



                                </div>



                            @endforelse



                        </div>



                    </div>



                @endforeach



            </div>



        </div>



    </div>





    <!-- DEALS TABLE -->

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">



        <div class="border-b p-6">



            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">



                <div>



                    <h2 class="text-lg font-semibold text-gray-900">

                        All Deals

                    </h2>



                    <p class="mt-1 text-sm text-gray-500">

                        Search and manage your sales opportunities.

                    </p>



                </div>





                <!-- SEARCH -->

                <form

                    action="{{ route('deals') }}"

                    method="GET"

                    class="flex flex-col gap-3 sm:flex-row"

                >



                    <input

                        type="text"

                        name="search"

                        value="{{ request('search') }}"

                        placeholder="Search deals..."

                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 sm:w-64"

                    >





                    <select

                        name="stage"

                        class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"

                    >



                        <option value="">

                            All Stages

                        </option>



                        <option value="new" @selected(request('stage') === 'new')>

                            New

                        </option>



                        <option value="qualified" @selected(request('stage') === 'qualified')>

                            Qualified

                        </option>



                        <option value="proposal" @selected(request('stage') === 'proposal')>

                            Proposal

                        </option>



                        <option value="negotiation" @selected(request('stage') === 'negotiation')>

                            Negotiation

                        </option>



                        <option value="won" @selected(request('stage') === 'won')>

                            Won

                        </option>



                        <option value="lost" @selected(request('stage') === 'lost')>

                            Lost

                        </option>



                    </select>





                    <button

                        type="submit"

                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"

                    >

                        Search

                    </button>





                    @if (request('search') || request('stage'))



                        <a

                            href="{{ route('deals') }}"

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

                            Deal

                        </th>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Customer

                        </th>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Value

                        </th>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Stage

                        </th>



                        <th class="px-6 py-4 font-semibold text-gray-500">

                            Close Date

                        </th>



                        <th class="min-w-[220px] px-6 py-4 font-semibold text-gray-500">

                            Action

                        </th>



                    </tr>



                </thead>





                <tbody class="divide-y divide-gray-100">



                    @forelse ($deals as $deal)



                        <tr class="hover:bg-gray-50">



                            <!-- DEAL -->

                            <td class="px-6 py-4">



                                <p class="font-semibold text-gray-900">

                                    {{ $deal->name }}

                                </p>



                                @if ($deal->lead)

                                    <p class="mt-1 text-xs text-gray-500">

                                        Lead: {{ $deal->lead->name }}

                                    </p>

                                @endif



                            </td>





                            <!-- CUSTOMER -->

                            <td class="px-6 py-4 text-gray-600">

                                {{ $deal->customer?->name ?? '—' }}

                            </td>





                            <!-- VALUE -->

                            <td class="px-6 py-4 font-semibold text-gray-900">

                                ₦{{ number_format((float) $deal->value, 2) }}

                            </td>





                            <!-- STAGE -->

                            <td class="px-6 py-4">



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



                            </td>





                            <!-- CLOSE DATE -->

                            <td class="px-6 py-4 text-gray-600">



                                {{ $deal->expected_close_date

                                    ? $deal->expected_close_date->format('M d, Y')

                                    : '—' }}



                            </td>





                            <!-- ACTIONS -->

                            <td class="whitespace-nowrap px-6 py-4">



                                <div class="flex flex-nowrap items-center gap-2">



                                    <a

                                        href="{{ route('deals.show', $deal) }}"

                                        class="inline-flex shrink-0 rounded-lg bg-gray-50 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100"

                                    >

                                        View

                                    </a>





                                    @if ($canManageDeals)
<a

                                        href="{{ route('deals.edit', $deal) }}"

                                        class="inline-flex shrink-0 rounded-lg bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-600 hover:bg-indigo-100"

                                    >

                                        Edit

                                    </a>





                                    <form

                                        action="{{ route('deals.destroy', $deal) }}"

                                        method="POST"

                                        class="m-0 shrink-0"

                                        onsubmit="return confirm('Are you sure you want to delete this deal?');"

                                    >



                                        @csrf

                                        @method('DELETE')



                                        <button

                                            type="submit"

                                            class="inline-flex shrink-0 whitespace-nowrap rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-100"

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

                                        💼

                                    </div>



                                    <h3 class="mt-4 text-sm font-semibold text-gray-900">

                                        No deals found

                                    </h3>



                                    <p class="mt-1 text-sm text-gray-500">

                                        Create your first deal to start building your pipeline.

                                    </p>



                                    <a

                                        href="{{ route('deals.create') }}"

                                        class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"

                                    >

                                        + Add Deal

                                    </a>



                                </div>



                            </td>



                        </tr>



                    @endforelse



                </tbody>



            </table>



        </div>





        <!-- PAGINATION -->

        @if ($deals->hasPages())



            <div class="border-t px-6 py-4">

                {{ $deals->links() }}

            </div>



        @endif



    </div>



</div>



@endsection