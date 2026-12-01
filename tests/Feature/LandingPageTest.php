<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_is_publicly_accessible(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Landing')
                ->has('loginUrl')
            );
    }

    public function test_login_url_points_to_a_login_path(): void
    {
        $this->get('/')
            ->assertInertia(fn (Assert $page) => $page
                ->where('loginUrl', fn (string $url) => str_ends_with($url, '/login'))
            );
    }
}
