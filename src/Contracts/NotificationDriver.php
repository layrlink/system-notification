<?php

namespace Layrlink\SystemNotifier\Contracts;

use Layrlink\SystemNotifier\NotificationMessage;

interface NotificationDriver
{
    public function send(NotificationMessage $message): bool;

    public function lastOutput(): ?string;
}
