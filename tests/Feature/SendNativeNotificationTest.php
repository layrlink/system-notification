<?php

namespace Layrlink\LaravelUbuntuNotifier\Tests\Feature;

use Layrlink\LaravelUbuntuNotifier\Facades\SystemNotifier;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;
use Layrlink\LaravelUbuntuNotifier\Tests\TestCase;

class SendNativeNotificationTest extends TestCase
{
    public function test_global_helper_and_facade_send_native_notification_with_optional_image(): void
    {
        $fake = SystemNotifier::fake();

        sendNativeNotification('Simple Alert');
        SystemNotifier::sendNativeNotification('With Image', '/path/to/photo.png');

        $fake->assertSentCount(2);
        $fake->assertSent(fn (NotificationMessage $m): bool => $m->title === 'Simple Alert' && $m->image === null);
        $fake->assertSent(fn (NotificationMessage $m): bool => $m->title === 'With Image' && $m->image === '/path/to/photo.png');
    }
}
