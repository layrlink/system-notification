<?php

namespace Layrlink\LaravelUbuntuNotifier\Contracts;

use Layrlink\LaravelUbuntuNotifier\NotificationMessage;

interface NotificationDriver
{
    public function send(NotificationMessage $message): bool;

    public function lastOutput(): ?string;
}
