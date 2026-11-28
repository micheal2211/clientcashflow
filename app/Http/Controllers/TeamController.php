<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    private function currentCompanyId(): int
    {
        $companyId = auth()->user()?->company_id;

        abort_unless(
            $companyId,
            403,
            'Your account is not assigned to a workspace.'
        );

        return (int) $companyId;
    }

    private function authorizeTeamMember(User $member): void
    {
        abort_unless(
            (int) $member->company_id === $this->currentCompanyId(),
            404
        );

        abort_if(
            $member->role === 'owner',
            403,
            'Owner accounts cannot be managed from this page.'
        );
    }

    public function index(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $query = User::where('company_id', $companyId);

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        $members = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totalMembers = User::where('company_id', $companyId)->count();

        return view('team.index', compact(
            'members',
            'totalMembers'
        ));
    }

    public function create()
    {
        $this->currentCompanyId();

        return view('team.create');
    }

    public function store(Request $request)
    {
        $companyId = $this->currentCompanyId();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['manager', 'sales_staff'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $company = Company::findOrFail($companyId);

        $company->users()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('team.index')
            ->with('success', 'Team member added successfully.');
    }

    public function edit(User $user)
    {
        $this->authorizeTeamMember($user);

        return view('team.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeTeamMember($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['manager', 'sales_staff'])],
        ]);

        $user->update($validated);

        return redirect()
            ->route('team.index')
            ->with('success', 'Team member updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->authorizeTeamMember($user);

        $user->delete();

        return redirect()
            ->route('team.index')
            ->with('success', 'Team member removed successfully.');
    }
}
