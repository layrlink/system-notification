<?php

use Layrlink\LaravelUbuntuNotifier\NotificationMessage;
use Layrlink\LaravelUbuntuNotifier\SystemNotifier;

if (! function_exists('sendNativeNotification')) {
    /**
     * Send a native system notification on Ubuntu/Linux, macOS, Windows, or Mobile.
     *
     * @param array<string, mixed> $options
     */
    function sendNativeNotification(
        NotificationMessage|string $message,
        ?string $image = null,
        array $options = [],
    ): bool {
        if (function_exists('app') && app()->bound(SystemNotifier::class)) {
            return app(SystemNotifier::class)->sendNativeNotification($message, $image, $options);
        }

        return (new SystemNotifier())->sendNativeNotification($message, $image, $options);
    }
}
