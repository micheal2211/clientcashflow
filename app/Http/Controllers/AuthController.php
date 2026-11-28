<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Display login page.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Authenticate a user.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {

            // Prevent session fixation.
            $request->session()->regenerate();

            return redirect()
                ->intended(route('dashboard'))
                ->with('success', 'Welcome back!');
        }

        return back()
            ->withErrors([
                'email' => 'The email or password is incorrect.',
            ])
            ->onlyInput('email');
    }

    /**
     * Display registration page.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Register a new user and create a company workspace.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'company_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        // Create user and workspace together.
        $user = DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),

                // New workspace registrants become owners.
                'role' => 'owner',
            ]);

            $companyName = trim(
                $validated['company_name'] ?? ''
            );

            if ($companyName === '') {
                $companyName = $validated['name']."'s Workspace";
            }

            $slug = Str::slug($companyName);

            if ($slug === '') {
                $slug = 'workspace';
            }

            $company = Company::create([
                'name' => $companyName,
                'slug' => $slug.'-'.$user->id,
            ]);

            // Assign user to the newly created workspace.
            $user->company()->associate($company);
            $user->save();

            return $user;
        });

        // Automatically log in the newly registered user.
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with(
                'success',
                'Your account and workspace were created successfully!'
            );
    }

    /**
     * Log out the authenticated user.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out.');
    }
}
