<?php

namespace Layrlink\LaravelUbuntuNotifier\Tests\Feature;

use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Layrlink\LaravelUbuntuNotifier\Facades\UbuntuNotifier;
use Layrlink\LaravelUbuntuNotifier\Tests\TestCase;
use Layrlink\LaravelUbuntuNotifier\UbuntuMessage;

class UbuntuChannelTest extends TestCase
{
    public function test_it_sends_notification_through_ubuntu_channel(): void
    {
        $fake = UbuntuNotifier::fake();

        $user = new class {
            use Notifiable;
        };

        $notification = new class extends Notification {
            public function via(object $notifiable): array
            {
                return ['ubuntu'];
            }

            public function toUbuntu(object $notifiable): UbuntuMessage
            {
                return UbuntuMessage::create('Order Shipped')
                    ->body('Order #1024 is on the way.')
                    ->success();
            }
        };

        $user->notify($notification);

        $fake->assertSent(function (UbuntuMessage $message): bool {
            return $message->title === 'Order Shipped'
                && $message->body === 'Order #1024 is on the way.';
        });
    }

    public function test_it_supports_on_demand_notifications_and_array_payloads(): void
    {
        $fake = UbuntuNotifier::fake();

        $notification = new class extends Notification {
            public function via(object $notifiable): array
            {
                return ['ubuntu'];
            }

            public function toUbuntu(object $notifiable): array
            {
                return [
                    'title' => 'Backup Complete',
                    'body' => 'Database snapshot saved.',
                    'urgency' => 'low',
                ];
            }
        };

        NotificationFacade::route('ubuntu', 'local')->notify($notification);

        $fake->assertSent(function (UbuntuMessage $message): bool {
            return $message->title === 'Backup Complete'
                && $message->body === 'Database snapshot saved.'
                && $message->urgency === 'low';
        });
    }
}
