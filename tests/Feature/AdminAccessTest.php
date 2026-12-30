<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Requests are rejected before any query runs, so no database is needed.
 */
class AdminAccessTest extends TestCase
{
    private const PUBLIC_ACTIONS = ['showHome', 'showCollection'];

    private function adminRoutes(): array
    {
        return collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => str_contains($route->getActionName(), 'AdminController@')
                && !in_array($route->getActionMethod(), self::PUBLIC_ACTIONS))
            ->all();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->assertNotEmpty($this->adminRoutes());

        foreach ($this->adminRoutes() as $route) {
            $this->call($route->methods()[0], $route->uri())->assertRedirect(route('login'));
        }
    }

    public function test_regular_users_are_forbidden(): void
    {
        $this->actingAs(User::factory()->make(['role' => 'user']));

        foreach ($this->adminRoutes() as $route) {
            $this->call($route->methods()[0], $route->uri())->assertForbidden();
        }
    }
}
