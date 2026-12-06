<?php

namespace Layrlink\LaravelUbuntuNotifier\Drivers;

use Layrlink\LaravelUbuntuNotifier\Contracts\NotificationDriver;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;

class NullDriver implements NotificationDriver
{
    public function send(NotificationMessage $message): bool
    {
        return false;
    }

    public function lastOutput(): ?string
    {
        return null;
    }
}
