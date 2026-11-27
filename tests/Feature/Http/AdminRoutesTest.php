<?php

namespace Tests\Feature\Http;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminRoutesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Routes in de beheeromgeving die een gast wel mag openen.
     *
     * @var list<string>
     */
    private const OPEN_FOR_GUESTS = ['admin.login', 'admin.login.store'];

    /**
     * Loopt elke /admin-route langs, ook routes die later worden toegevoegd,
     * zodat er nooit eentje per ongeluk zonder login bereikbaar is.
     */
    public function test_every_admin_route_sends_a_guest_to_the_login_page(): void
    {
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            $name = $route->getName();

            if (! Str::startsWith((string) $name, 'admin.') || in_array($name, self::OPEN_FOR_GUESTS, true)) {
                continue;
            }

            $url = route($name, array_fill_keys($route->parameterNames(), 1));

            foreach (array_diff($route->methods(), ['HEAD']) as $method) {
                $this->assertTrue(
                    $this->call($method, $url)->isRedirect(route('admin.login')),
                    "{$method} {$url} is open voor gasten.",
                );
                $checked++;
            }
        }

        $this->assertGreaterThanOrEqual(16, $checked, 'Er zijn minder admin-routes gevonden dan verwacht.');
    }
}
