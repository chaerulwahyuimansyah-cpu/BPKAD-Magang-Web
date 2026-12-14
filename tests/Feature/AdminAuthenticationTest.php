<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_with_correct_credentials(): void
    {
        $admin = Admin::factory()->create(['email' => 'admin@bpkad.go.id']);

        $this->post(route('admin.login.attempt'), [
            'email' => 'admin@bpkad.go.id',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_admin_cannot_login_with_wrong_password(): void
    {
        Admin::factory()->create(['email' => 'admin@bpkad.go.id']);

        $this->post(route('admin.login.attempt'), [
            'email' => 'admin@bpkad.go.id',
            'password' => 'password-salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_admin_can_logout(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');
    }

    public function test_authenticated_admin_is_redirected_away_from_login_page(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_guest_cannot_access_admin_applicants_reports_and_settings(): void
    {
        foreach (['admin.applicants.index', 'admin.contents.index', 'admin.settings.index', 'admin.periods.index', 'admin.reports.index'] as $route) {
            $this->get(route($route))->assertRedirect(route('admin.login'));
        }
    }
}
