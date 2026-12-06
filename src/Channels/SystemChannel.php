<?php

namespace Layrlink\LaravelUbuntuNotifier\Channels;

use Illuminate\Notifications\Notification;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;
use Layrlink\LaravelUbuntuNotifier\SystemNotifier;

class SystemChannel
{
    public function __construct(
        protected SystemNotifier $notifier,
    ) {}

    public function send(object $notifiable, Notification $notification): bool
    {
        $message = null;

        if (method_exists($notification, 'toSystem')) {
            $message = $notification->toSystem($notifiable);
        } elseif (method_exists($notification, 'toUbuntu')) {
            $message = $notification->toUbuntu($notifiable);
        }

        if ($message === null) {
            return false;
        }

        if (is_array($message)) {
            $title = (string) ($message['title'] ?? '');
            $body = (string) ($message['body'] ?? '');

            return $this->notifier->send($title, $body, $message);
        }

        if ($message instanceof NotificationMessage || is_string($message)) {
            return $this->notifier->send($message);
        }

        return false;
    }
}
