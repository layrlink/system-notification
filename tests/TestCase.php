<?php

namespace Layrlink\SystemNotifier\Tests;

use Layrlink\SystemNotifier\Facades\UbuntuNotifier;
use Layrlink\SystemNotifier\UbuntuNotifierServiceProvider;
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
