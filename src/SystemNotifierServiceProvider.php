<?php

namespace Layrlink\LaravelUbuntuNotifier;

use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\ServiceProvider;
use Layrlink\LaravelUbuntuNotifier\Channels\SystemChannel;
use Layrlink\LaravelUbuntuNotifier\Channels\UbuntuChannel;
use Layrlink\LaravelUbuntuNotifier\Commands\NotifyCommand;

class SystemNotifierServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/system-notifier.php',
            'system-notifier'
        );

        $this->app->singleton(SystemNotifier::class, function ($app): SystemNotifier {
            return new SystemNotifier($this->resolveConfig($app));
        });

        $this->app->alias(SystemNotifier::class, 'system-notifier');

        $this->app->singleton(UbuntuNotifier::class, function ($app): UbuntuNotifier {
            return new UbuntuNotifier($this->resolveConfig($app));
        });

        $this->app->alias(UbuntuNotifier::class, 'ubuntu-notifier');
    }

    public function boot(): void
    {
        Notification::resolved(function (ChannelManager $service): void {
            $service->extend('system', fn ($app): SystemChannel => $app->make(SystemChannel::class));
            $service->extend('ubuntu', fn ($app): UbuntuChannel => $app->make(UbuntuChannel::class));
        });

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/system-notifier.php' => config_path('system-notifier.php'),
            ], 'system-notifier-config');

            $this->commands([
                NotifyCommand::class,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function resolveConfig(object $app): array
    {
        $systemConfig = (array) $app['config']->get('system-notifier', []);
        $legacyUbuntuConfig = (array) $app['config']->get('ubuntu-notifier', []);

        return array_merge($systemConfig, $legacyUbuntuConfig);
    }
}
