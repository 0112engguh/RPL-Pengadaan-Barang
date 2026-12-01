<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Tamu yang membuka / melihat halaman landing publik.
     */
    public function test_guest_sees_landing_page_from_root(): void
    {
        $this->get('/')->assertOk();
    }

    /**
     * User yang sudah login diarahkan ke dashboard dari /.
     */
    public function test_authenticated_user_is_redirected_to_dashboard_from_root(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'is_active' => true]);

        $this->actingAs($staff)->get('/')->assertRedirect(route('dashboard'));
    }
}
