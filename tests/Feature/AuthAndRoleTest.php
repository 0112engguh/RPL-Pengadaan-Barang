<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertOk(); // halaman landing publik
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/login')->assertOk();
    }

    public function test_user_can_login_and_is_redirected_by_role(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'is_active' => true]);

        $this->post('/login', ['email' => $staff->email, 'password' => 'password'])
            ->assertRedirect(route('staff.dashboard'));

        $this->assertAuthenticatedAs($staff);
    }

    public function test_login_fails_with_wrong_password_or_inactive_account(): void
    {
        $user = User::factory()->create(['role' => 'staff', 'is_active' => false]);

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_roles_cannot_access_each_others_areas(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $approver = User::factory()->create(['role' => 'approver']);
        $procurement = User::factory()->create(['role' => 'procurement']);

        $this->actingAs($staff)->get('/staff/dashboard')->assertOk();
        $this->actingAs($staff)->get('/approver/dashboard')->assertForbidden();
        $this->actingAs($approver)->get('/staff/dashboard')->assertForbidden();
        $this->actingAs($procurement)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_super_admin_can_access_every_role_area(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/staff/dashboard')->assertOk();
        $this->actingAs($admin)->get('/approver/dashboard')->assertOk();
        $this->actingAs($admin)->get('/procurement/dashboard')->assertOk();
    }

    public function test_logout_ends_the_session(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_super_admin_can_manage_items_and_vendors_in_admin_area(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $procurement = User::factory()->create(['role' => 'procurement']);

        $this->actingAs($admin)->get('/admin/items')->assertOk();
        $this->actingAs($admin)->get('/admin/vendors')->assertOk();

        $this->actingAs($procurement)->get('/admin/items')->assertForbidden();
        $this->actingAs($procurement)->get('/admin/vendors')->assertForbidden();

        // Route procurement yang ada tidak berubah.
        $this->actingAs($procurement)->get('/procurement/items')->assertOk();
        $this->actingAs($procurement)->get('/procurement/vendors')->assertOk();
    }
}
