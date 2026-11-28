
@extends('layouts.app')

@section('title', 'Company Settings - ClientFlow CRM')

@section('content')

<div style="padding:30px; max-width:1000px;">

    {{-- Header --}}
    <div style="margin-bottom:28px;">
        <h1 style="font-size:28px; font-weight:700; margin:0;">
            Company Settings
        </h1>

        <p style="color:#6b7280; margin-top:6px;">
            Manage your business profile and workspace information.
        </p>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:14px 18px; border-radius:8px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:15px 18px; border-radius:8px; margin-bottom:20px;">
            <strong>Please correct the following errors:</strong>

            <ul style="margin:10px 0 0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Workspace Information --}}
    <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05); margin-bottom:22px;">

        <h2 style="font-size:19px; font-weight:700; margin:0 0 8px;">
            Workspace Information
        </h2>

        <p style="font-size:14px; color:#6b7280; margin:0 0 20px;">
            Your company's profile information.
        </p>

        <div style="background:#f9fafb; padding:15px; border-radius:8px;">
            <div style="font-size:13px; color:#6b7280;">
                Workspace Slug
            </div>

            <div style="font-weight:600; margin-top:5px;">
                {{ $company->slug }}
            </div>
        </div>

    </div>

    {{-- Company Profile Form --}}
    <div style="background:white; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        <h2 style="font-size:19px; font-weight:700; margin:0 0 8px;">
            Business Profile
        </h2>

        <p style="font-size:14px; color:#6b7280; margin:0 0 25px;">
            Update the details associated with your workspace.
        </p>

        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

                {{-- Company Name --}}
                <div>
                    <label for="name" style="display:block; font-weight:600; margin-bottom:7px;">
                        Company Name *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $company->name) }}"
                        maxlength="255"
                        required
                        style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                    >
                </div>

                {{-- Industry --}}
                <div>
                    <label for="industry" style="display:block; font-weight:600; margin-bottom:7px;">
                        Industry
                    </label>

                    <input
                        type="text"
                        id="industry"
                        name="industry"
                        value="{{ old('industry', $company->industry) }}"
                        maxlength="255"
                        placeholder="e.g. Technology, Retail"
                        style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                    >
                </div>

                {{-- Company Email --}}
                <div>
                    <label for="email" style="display:block; font-weight:600; margin-bottom:7px;">
                        Business Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $company->email) }}"
                        maxlength="255"
                        placeholder="business@example.com"
                        style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                    >
                </div>

                {{-- Phone --}}
                <div>
                    <label for="phone" style="display:block; font-weight:600; margin-bottom:7px;">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $company->phone) }}"
                        maxlength="50"
                        placeholder="e.g. +234..."
                        style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                    >
                </div>

                {{-- Website --}}
                <div style="grid-column:1 / -1;">
                    <label for="website" style="display:block; font-weight:600; margin-bottom:7px;">
                        Website
                    </label>

                    <input
                        type="url"
                        id="website"
                        name="website"
                        value="{{ old('website', $company->website) }}"
                        maxlength="255"
                        placeholder="https://example.com"
                        style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
                    >

                    <p style="font-size:12px; color:#6b7280; margin-top:6px;">
                        Include https:// at the beginning of your website address.
                    </p>
                </div>

            </div>

            {{-- Buttons --}}
            <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:28px;">

                <a
                    href="{{ route('dashboard') }}"
                    style="background:#f3f4f6; color:#111827; padding:12px 20px; border-radius:8px; text-decoration:none; font-weight:600;"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    style="background:#2563eb; color:white; border:0; padding:12px 22px; border-radius:8px; font-weight:600; cursor:pointer;"
                >
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
