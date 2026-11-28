<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $company = Company::create([
            'name' => 'Test Company',
            'slug' => Str::slug('Test Company'),
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
            'role' => 'owner',
        ]);

        $response = $this->actingAs($user)
            ->get(route('dashboard'));

        $response->assertOk();
    }
}
