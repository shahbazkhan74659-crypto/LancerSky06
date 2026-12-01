<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AppShellTest extends TestCase
{
    use RefreshDatabase;

    /**
     * The only addresses a visitor may reach without signing in. Adding to this
     * list makes something public, so do it on purpose.
     */
    private const PUBLIC_ROUTES = [
        '/',
        'api/auth/login',
        'api/auth/password/forgot',
        'api/auth/password/verify',
        'api/auth/password/continue', // refuses without a verified code
        'api/auth/password/reset', // refuses without a verified code
        'up', // Laravel's health check: shows only that the app is running
    ];

    private const PAGES = ['/home', '/profile', '/a-page-added-later', '/a/nested/page'];

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite(); // the tests do not need built assets
    }

    public function test_the_sign_in_page_is_public(): void
    {
        $this->get('/')->assertOk()->assertSee('id="app"', false);
    }

    public function test_guests_are_sent_to_sign_in_from_every_other_page(): void
    {
        foreach (self::PAGES as $path) {
            $this->get($path)->assertRedirect('/');
        }
    }

    public function test_signed_in_users_get_the_vue_shell_on_every_page(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (self::PAGES as $path) {
            $this->get($path)->assertOk()->assertSee('id="app"', false);
        }
    }

    public function test_an_unknown_api_address_is_not_found(): void
    {
        $this->getJson('/api/nothing-here')->assertNotFound();
    }

    public function test_every_route_requires_login_unless_listed_as_public(): void
    {
        foreach (Route::getRoutes() as $route) {
            if (in_array($route->uri(), self::PUBLIC_ROUTES, true)) {
                continue;
            }

            $this->assertContains('auth', $route->gatherMiddleware(), "Route '{$route->uri()}' is open to guests.");
        }
    }

    public function test_the_shell_hands_out_the_csrf_cookie_the_vue_app_needs(): void
    {
        $this->get('/')->assertCookie('XSRF-TOKEN');
    }
}
