<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanySettingsController extends Controller
{
    /**
     * Get the company belonging to the authenticated Owner.
     */
    private function currentCompany(Request $request): Company
    {
        $user = $request->user();

        // Only Owners can manage company settings.
        abort_unless(
            $user && $user->role === 'owner',
            403,
            'Only company owners can manage company settings.'
        );

        // Ensure the user belongs to a workspace.
        abort_unless(
            $user->company_id,
            403,
            'Your account is not assigned to a company workspace.'
        );

        // Retrieve only the authenticated user's company.
        return Company::query()
            ->whereKey($user->company_id)
            ->firstOrFail();
    }

    /**
     * Display company settings.
     */
    public function edit(Request $request)
    {
        $company = $this->currentCompany($request);

        return view('settings.index', compact('company'));
    }

    /**
     * Update company settings.
     */
    public function update(Request $request)
    {
        $company = $this->currentCompany($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
        ]);

        $company->fill($validated);
        $company->save();

        return redirect()
            ->route('settings')
            ->with('success', 'Company settings updated successfully.');
    }
}
