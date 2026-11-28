
@extends('layouts.app')

@section('content')
<div style="padding:30px; max-width:850px;">

    <h1 style="font-size:28px; font-weight:700;">Add Team Member</h1>
    <p style="color:#6b7280; margin:6px 0 25px;">
        Create an account for someone in your workspace.
    </p>

    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:15px; border-radius:8px; margin-bottom:20px;">
            <ul style="padding-left:20px; margin:0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('team.store') }}" method="POST"
          style="background:white; padding:25px; border-radius:12px;">
        @csrf

        <label style="display:block; font-weight:600; margin-bottom:7px;">Full Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required
               style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px; margin-bottom:18px;">

        <label style="display:block; font-weight:600; margin-bottom:7px;">Email Address</label>
        <input type="email" name="email" value="{{ old('email') }}" required
               style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px; margin-bottom:18px;">

        <label style="display:block; font-weight:600; margin-bottom:7px;">Role</label>
        <select name="role" required
                style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px; margin-bottom:18px;">
            <option value="manager" @selected(old('role') === 'manager')>Manager</option>
            <option value="sales_staff" @selected(old('role', 'sales_staff') === 'sales_staff')>Sales Staff</option>
        </select>

        <label style="display:block; font-weight:600; margin-bottom:7px;">Temporary Password</label>
        <input type="password" name="password" required minlength="8"
               autocomplete="new-password"
               style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px; margin-bottom:18px;">

        <label style="display:block; font-weight:600; margin-bottom:7px;">Confirm Password</label>
        <input type="password" name="password_confirmation" required minlength="8"
               autocomplete="new-password"
               style="width:100%; padding:12px; border:1px solid #d1d5db; border-radius:8px; margin-bottom:25px;">

        <div style="display:flex; justify-content:flex-end; gap:12px;">
            <a href="{{ route('team.index') }}"
               style="padding:12px 18px; background:#f3f4f6; color:#111827; border-radius:8px; text-decoration:none;">
                Cancel
            </a>

            <button type="submit"
                    style="padding:12px 20px; background:#2563eb; color:white; border:0; border-radius:8px; cursor:pointer; font-weight:600;">
                Create Member
            </button>
        </div>
    </form>

</div>
@endsection
