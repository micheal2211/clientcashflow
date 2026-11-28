
@extends('layouts.app')

@section('content')
<div style="padding:30px;">

    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:25px; flex-wrap:wrap;">

        <div>
            <h1 style="font-size:28px; font-weight:700; margin:0;">
                Team Management
            </h1>

            <p style="color:#6b7280; margin-top:5px;">
                Manage people in your company workspace.
            </p>
        </div>

        <a href="{{ route('team.create') }}"
           style="display:inline-block; background:#2563eb; color:white; padding:12px 20px; border-radius:8px; text-decoration:none; font-weight:600; white-space:nowrap;">
            + Add Member
        </a>

    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:14px; border-radius:8px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:14px; border-radius:8px; margin-bottom:20px;">
            <strong>Please check the following:</strong>

            <ul style="margin:8px 0 0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Workspace Members --}}
    <div style="background:white; padding:20px; border-radius:12px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        <div style="font-size:14px; color:#6b7280;">
            Workspace Members
        </div>

        <div style="font-size:30px; font-weight:700; margin-top:6px;">
            {{ $totalMembers }}
        </div>

    </div>

    {{-- Search and Role Filter --}}
    <form method="GET"
          action="{{ route('team.index') }}"
          style="display:flex; gap:12px; margin-bottom:20px; flex-wrap:wrap;">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search name or email..."
            style="flex:1; min-width:200px; padding:12px; border:1px solid #d1d5db; border-radius:8px;"
        >

        <select
            name="role"
            style="padding:12px; border:1px solid #d1d5db; border-radius:8px;"
        >
            <option value="">All Roles</option>

            <option value="owner" @selected(request('role') === 'owner')>
                Owner
            </option>

            <option value="manager" @selected(request('role') === 'manager')>
                Manager
            </option>

            <option value="sales_staff" @selected(request('role') === 'sales_staff')>
                Sales Staff
            </option>
        </select>

        <button
            type="submit"
            style="background:#111827; color:white; padding:12px 18px; border:0; border-radius:8px; cursor:pointer;"
        >
            Search
        </button>

    </form>

    {{-- Team Members Table --}}
    <div style="background:white; border-radius:12px; overflow-x:auto; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

        <table style="width:100%; border-collapse:collapse; min-width:650px;">

            <thead style="background:#f9fafb;">
                <tr>
                    <th style="text-align:left; padding:16px;">Name</th>
                    <th style="text-align:left; padding:16px;">Email</th>
                    <th style="text-align:left; padding:16px;">Role</th>
                    <th style="text-align:left; padding:16px;">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($members as $member)

                    <tr style="border-top:1px solid #e5e7eb;">

                        {{-- Name --}}
                        <td style="padding:16px; font-weight:600;">
                            {{ $member->name }}

                            @if($member->id === auth()->id())
                                <span style="color:#6b7280; font-size:12px;">
                                    (You)
                                </span>
                            @endif
                        </td>

                        {{-- Email --}}
                        <td style="padding:16px;">
                            {{ $member->email }}
                        </td>

                        {{-- Role --}}
                        <td style="padding:16px;">
                            @if($member->role === 'owner')
                                Owner
                            @elseif($member->role === 'manager')
                                Manager
                            @elseif($member->role === 'sales_staff')
                                Sales Staff
                            @else
                                {{ ucfirst(str_replace('_', ' ', $member->role ?? 'Unassigned')) }}
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td style="padding:16px; white-space:nowrap;">

                            @if($member->role !== 'owner')

                                <a
                                    href="{{ route('team.edit', $member) }}"
                                    style="color:#2563eb; text-decoration:none; font-weight:600; margin-right:12px;"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('team.destroy', $member) }}"
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Remove this team member?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        style="background:#fee2e2; color:#b91c1c; padding:7px 10px; border:0; border-radius:6px; cursor:pointer;"
                                    >
                                        Remove
                                    </button>

                                </form>

                            @else

                                <span style="color:#9ca3af;">
                                    Owner account
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" style="padding:35px; text-align:center; color:#6b7280;">
                            No team members found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        {{-- Pagination --}}
        @if($members->hasPages())
            <div style="padding:18px;">
                {{ $members->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
