
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanySettingsController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SecurityController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

});

/*
|--------------------------------------------------------------------------
| Protected CRM Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Home
    Route::get('/', function () {
        return redirect()->route('dashboard');
    })->name('home');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Customers
    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers');

    Route::get('/customers/create', [CustomerController::class, 'create'])
        ->name('customers.create');

    Route::post('/customers', [CustomerController::class, 'store'])
        ->name('customers.store');

    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])
        ->middleware('role:owner,manager')
        ->name('customers.edit');

    Route::put('/customers/{customer}', [CustomerController::class, 'update'])
        ->middleware('role:owner,manager')
        ->name('customers.update');

    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
        ->middleware('role:owner,manager')
        ->name('customers.destroy');

    Route::get('/customers/{customer}', [CustomerController::class, 'show'])
        ->name('customers.show');

    // Leads
    Route::get('/leads', [LeadController::class, 'index'])
        ->name('leads');

    Route::get('/leads/create', [LeadController::class, 'create'])
        ->name('leads.create');

    Route::post('/leads', [LeadController::class, 'store'])
        ->name('leads.store');

    Route::get('/leads/{lead}', [LeadController::class, 'show'])
        ->name('leads.show');

    Route::get('/leads/{lead}/edit', [LeadController::class, 'edit'])
        ->name('leads.edit');

    Route::put('/leads/{lead}', [LeadController::class, 'update'])
        ->name('leads.update');

    Route::delete('/leads/{lead}', [LeadController::class, 'destroy'])
        ->middleware('role:owner,manager')
        ->name('leads.destroy');

    Route::get('/leads/{lead}/edit', [LeadController::class, 'edit'])
        ->middleware('role:owner,manager')
        ->name('leads.edit');

    Route::put('/leads/{lead}', [LeadController::class, 'update'])
        ->middleware('role:owner,manager')
        ->name('leads.update');

    // Deals
    Route::get('/deals', [DealController::class, 'index'])
        ->name('deals');

    Route::get('/deals/create', [DealController::class, 'create'])
        ->name('deals.create');

    Route::post('/deals', [DealController::class, 'store'])
        ->name('deals.store');

    Route::get('/deals/{deal}', [DealController::class, 'show'])
        ->name('deals.show');

    Route::get('/deals/{deal}/edit', [DealController::class, 'edit'])
        ->name('deals.edit');

    Route::put('/deals/{deal}', [DealController::class, 'update'])
        ->name('deals.update');

    Route::delete('/deals/{deal}', [DealController::class, 'destroy'])
        ->middleware('role:owner,manager')
        ->name('deals.destroy');

    Route::get('/deals/{deal}/edit', [DealController::class, 'edit'])
        ->middleware('role:owner,manager')
        ->name('deals.edit');

    Route::put('/deals/{deal}', [DealController::class, 'update'])
        ->middleware('role:owner,manager')
        ->name('deals.update');

    // Tasks
    Route::get('/tasks', [TaskController::class, 'index'])
        ->name('tasks');

    Route::get('/tasks/create', [TaskController::class, 'create'])
        ->name('tasks.create');

    Route::post('/tasks', [TaskController::class, 'store'])
        ->name('tasks.store');

    Route::get('/tasks/{task}', [TaskController::class, 'show'])
        ->name('tasks.show');

    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
        ->name('tasks.edit');

    Route::put('/tasks/{task}', [TaskController::class, 'update'])
        ->name('tasks.update');

    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->middleware('role:owner,manager')
        ->name('tasks.destroy');

    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
        ->middleware('role:owner,manager')
        ->name('tasks.edit');

    Route::put('/tasks/{task}', [TaskController::class, 'update'])
        ->middleware('role:owner,manager')
        ->name('tasks.update');

    // Meetings
    Route::get('/meetings', [MeetingController::class, 'index'])
        ->name('meetings');

    Route::get('/meetings/create', [MeetingController::class, 'create'])
        ->name('meetings.create');

    Route::post('/meetings', [MeetingController::class, 'store'])
        ->name('meetings.store');

    Route::get('/meetings/{meeting}', [MeetingController::class, 'show'])
        ->name('meetings.show');

    Route::get('/meetings/{meeting}/edit', [MeetingController::class, 'edit'])
        ->name('meetings.edit');

    Route::put('/meetings/{meeting}', [MeetingController::class, 'update'])
        ->name('meetings.update');

    Route::delete('/meetings/{meeting}', [MeetingController::class, 'destroy'])
        ->middleware('role:owner,manager')
        ->name('meetings.destroy');

    Route::get('/meetings/{meeting}/edit', [MeetingController::class, 'edit'])
        ->middleware('role:owner,manager')
        ->name('meetings.edit');

    Route::put('/meetings/{meeting}', [MeetingController::class, 'update'])
        ->middleware('role:owner,manager')
        ->name('meetings.update');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('role:owner,manager')
        ->name('reports');

    // Team Management — Owners only
    Route::prefix('team')
        ->name('team.')
        ->middleware('role:owner')
        ->group(function () {

            Route::get('/', [TeamController::class, 'index'])
                ->name('index');

            Route::get('/create', [TeamController::class, 'create'])
                ->name('create');

            Route::post('/', [TeamController::class, 'store'])
                ->name('store');

            Route::get('/{user}/edit', [TeamController::class, 'edit'])
                ->name('edit');

            Route::put('/{user}', [TeamController::class, 'update'])
                ->name('update');

            Route::delete('/{user}', [TeamController::class, 'destroy'])
                ->name('destroy');
        });

    // Personal Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Personal Security Settings
    Route::get('/security', [SecurityController::class, 'edit'])
        ->middleware('password.confirm')
        ->name('security.edit');

    Route::put('/user/password', [SecurityController::class, 'update'])
        ->name('user-password.update');

    // Company Settings — Owners only
    Route::get('/settings', [CompanySettingsController::class, 'edit'])
        ->middleware('role:owner')
        ->name('settings');

    Route::put('/settings', [CompanySettingsController::class, 'update'])
        ->middleware('role:owner')
        ->name('settings.update');

});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
