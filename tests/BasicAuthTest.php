<?php

declare(strict_types=1);

namespace Hryha\SimpleBasicAuth\Tests;

use Hryha\SimpleBasicAuth\SimpleBasicAuth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

class BasicAuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(SimpleBasicAuth::class)
            ->get('/protected-route', fn () => response('ok'));
    }

    public function test_it_denies_access_without_proper_credentials(): void
    {
        $this->get('/protected-route')
            ->assertStatus(401);
    }

    public function test_it_allows_access_with_proper_credentials(): void
    {
        Config::set('simple-basic-auth.credentials', ['login' => 'pass']);

        $this->withHeaders(['Authorization' => 'Basic '.base64_encode('login:pass')])
            ->get('/protected-route')
            ->assertStatus(200)
            ->assertSee('ok');
    }

    public function test_it_denies_access_if_login_is_not_allowed(): void
    {
        Route::middleware(SimpleBasicAuth::using(['login']))
            ->get('/restricted-route', fn () => response('ok'));

        Config::set('simple-basic-auth.credentials', ['other_login' => 'pass']);

        $this->withServerVariables(['PHP_AUTH_USER' => 'other_login', 'PHP_AUTH_PW' => 'pass'])
            ->get('/restricted-route')
            ->assertStatus(401);
    }
}
