<?php

declare(strict_types=1);

namespace Hryha\SimpleBasicAuth\Tests;

use Hryha\SimpleBasicAuth\SimpleBasicAuthServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageConfigPath($app): array
    {
        return [
            __DIR__.'/../config/simple-basic-auth.php' => 'simple-basic-auth',
        ];
    }

    protected function getPackageProviders($app): array
    {
        return [SimpleBasicAuthServiceProvider::class];
    }
}
