@extends('layouts.app')

@section('content')

<div style="padding: 30px;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h1 style="font-size:28px; font-weight:700; margin:0;">Edit Deal</h1>
            <p style="color:#6b7280; margin-top:5px;">
                Update deal information
            </p>
        </div>

        <a href="{{ route('deals.show', $deal) }}"
           style="background:#f3f4f6; color:#111827; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:600;">
            ← Back
        </a>
    </div>


    @if ($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:15px; border-radius:8px; margin-bottom:20px;">
            <strong>Please fix the following:</strong>

            <ul style="margin-top:10px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('deals.update', $deal) }}" method="POST"
          style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05);">

        @csrf
        @method('PUT')


        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

            {{-- Deal Name --}}
            <div>
                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Deal Name
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $deal->name) }}"
                       required
                       style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;">
            </div>


            {{-- Deal Value --}}
            <div>
                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Deal Value
                </label>

                <input type="number"
                       name="value"
                       value="{{ old('value', $deal->value) }}"
                       step="0.01"
                       min="0"
                       required
                       style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;">
            </div>


            {{-- Customer --}}
            <div>
                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Customer
                </label>

                <select name="customer_id"
                        style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;">

                    <option value="">-- Select Customer --</option>

                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}"
                            {{ old('customer_id', $deal->customer_id) == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }}
                            @if($customer->company)
                                - {{ $customer->company }}
                            @endif
                        </option>
                    @endforeach

                </select>
            </div>


            {{-- Related Lead --}}
            <div>
                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Related Lead
                </label>

                <select name="lead_id"
                        style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;">

                    <option value="">-- Select Lead --</option>

                    @foreach ($leads as $lead)
                        <option value="{{ $lead->id }}"
                            {{ old('lead_id', $deal->lead_id) == $lead->id ? 'selected' : '' }}>
                            {{ $lead->name }}
                            @if($lead->company)
                                - {{ $lead->company }}
                            @endif
                        </option>
                    @endforeach

                </select>
            </div>


            {{-- Stage --}}
            <div>
                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Deal Stage
                </label>

                <select name="stage"
                        required
                        style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;">

                    @php
                        $stages = [
                            'new' => 'New',
                            'qualified' => 'Qualified',
                            'proposal' => 'Proposal',
                            'negotiation' => 'Negotiation',
                            'won' => 'Won',
                            'lost' => 'Lost',
                        ];
                    @endphp

                    @foreach ($stages as $value => $label)
                        <option value="{{ $value }}"
                            {{ old('stage', $deal->stage) === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach

                </select>
            </div>


            {{-- Expected Close Date --}}
            <div>
                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Expected Close Date
                </label>

                <input type="date"
                       name="expected_close_date"
                       value="{{ old('expected_close_date', $deal->expected_close_date?->format('Y-m-d')) }}"
                       style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;">
            </div>


            {{-- Assigned To --}}
            <div style="grid-column:1 / -1;">
                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Assigned To
                </label>

                <input type="text"
                       name="assigned_to"
                       value="{{ old('assigned_to', $deal->assigned_to) }}"
                       placeholder="Sales staff name"
                       style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;">
            </div>


            {{-- Notes --}}
            <div style="grid-column:1 / -1;">
                <label style="display:block; font-weight:600; margin-bottom:7px;">
                    Notes
                </label>

                <textarea name="notes"
                          rows="5"
                          placeholder="Add notes about this deal..."
                          style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;">{{ old('notes', $deal->notes) }}</textarea>
            </div>

        </div>


        <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:25px;">

            <a href="{{ route('deals.show', $deal) }}"
               style="background:#f3f4f6; color:#111827; padding:12px 20px; border-radius:8px; text-decoration:none; font-weight:600;">
                Cancel
            </a>

            <button type="submit"
                    style="background:#2563eb; color:white; border:none; padding:12px 22px; border-radius:8px; font-weight:600; cursor:pointer;">
                Update Deal
            </button>

        </div>

    </form>

</div>

@endsection