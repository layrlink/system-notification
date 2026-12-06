<?php

namespace Layrlink\LaravelUbuntuNotifier\Tests;

use Layrlink\LaravelUbuntuNotifier\Facades\UbuntuNotifier;
use Layrlink\LaravelUbuntuNotifier\UbuntuNotifierServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            UbuntuNotifierServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'UbuntuNotifier' => UbuntuNotifier::class,
        ];
    }
}
