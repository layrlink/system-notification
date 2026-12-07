<?php

namespace Layrlink\SystemNotifier\Drivers;

use Layrlink\SystemNotifier\Contracts\NotificationDriver;
use Layrlink\SystemNotifier\NotificationMessage;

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
