<?php

namespace Layrlink\SystemNotifier\Facades;

use Illuminate\Support\Facades\Facade;
use Layrlink\SystemNotifier\NotificationMessage;
use Layrlink\SystemNotifier\SystemNotifier as SystemNotifierService;
use Layrlink\SystemNotifier\Testing\UbuntuNotifierFake;
use Layrlink\SystemNotifier\UbuntuNotifier as UbuntuNotifierService;

/**
 * @method static bool sendNativeNotification(NotificationMessage|string $message, ?string $image = null, array<string, mixed> $options = [])
 * @method static bool send(NotificationMessage|string $message, string $body = '', array<string, mixed> $options = [])
 * @method static bool info(string $title, string $body = '', array<string, mixed> $options = [])
 * @method static bool success(string $title, string $body = '', array<string, mixed> $options = [])
 * @method static bool warning(string $title, string $body = '', array<string, mixed> $options = [])
 * @method static bool error(string $title, string $body = '', array<string, mixed> $options = [])
 * @method static ?string lastOutput()
 *
 * @see \Layrlink\SystemNotifier\UbuntuNotifier
 */
class UbuntuNotifier extends Facade
{
    public static function fake(): UbuntuNotifierFake
    {
        $fake = new UbuntuNotifierFake((array) config('system-notifier', []));

        static::swap($fake);
        static::$app->instance(UbuntuNotifierService::class, $fake);
        static::$app->instance(SystemNotifierService::class, $fake);
        static::$app->instance('system-notifier', $fake);

        return $fake;
    }

    protected static function getFacadeAccessor(): string
    {
        return 'ubuntu-notifier';
    }
}
