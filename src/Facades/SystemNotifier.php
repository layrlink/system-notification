<?php

namespace Layrlink\LaravelUbuntuNotifier\Facades;

use Illuminate\Support\Facades\Facade;
use Layrlink\LaravelUbuntuNotifier\Contracts\NotificationDriver;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;
use Layrlink\LaravelUbuntuNotifier\SystemNotifier as SystemNotifierService;
use Layrlink\LaravelUbuntuNotifier\Testing\SystemNotifierFake;
use Layrlink\LaravelUbuntuNotifier\UbuntuNotifier;

/**
 * @method static bool sendNativeNotification(NotificationMessage|string $message, ?string $image = null, array<string, mixed> $options = [])
 * @method static bool send(NotificationMessage|string $message, string $body = '', array<string, mixed> $options = [])
 * @method static bool info(string $title, string $body = '', array<string, mixed> $options = [])
 * @method static bool success(string $title, string $body = '', array<string, mixed> $options = [])
 * @method static bool warning(string $title, string $body = '', array<string, mixed> $options = [])
 * @method static bool error(string $title, string $body = '', array<string, mixed> $options = [])
 * @method static NotificationDriver driver(?string $name = null)
 * @method static string resolveDriverName(?string $name = null)
 * @method static ?string lastOutput()
 *
 * @see \Layrlink\LaravelUbuntuNotifier\SystemNotifier
 */
class SystemNotifier extends Facade
{
    public static function fake(): SystemNotifierFake
    {
        $fake = new SystemNotifierFake((array) config('system-notifier', []));

        static::swap($fake);
        static::$app->instance(SystemNotifierService::class, $fake);
        static::$app->instance(UbuntuNotifier::class, $fake);
        static::$app->instance('ubuntu-notifier', $fake);

        return $fake;
    }

    protected static function getFacadeAccessor(): string
    {
        return 'system-notifier';
    }
}
