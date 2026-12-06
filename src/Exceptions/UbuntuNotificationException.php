<?php

namespace Layrlink\LaravelUbuntuNotifier\Exceptions;

use RuntimeException;

class UbuntuNotificationException extends RuntimeException
{
    public static function commandFailed(string $command, string $errorOutput, int $exitCode): self
    {
        $details = trim($errorOutput) !== '' ? trim($errorOutput) : 'Unknown error';

        return new self(
            sprintf('Ubuntu notification command [%s] failed with exit code %d: %s', $command, $exitCode, $details)
        );
    }

    public static function invalidUrgency(string $urgency): self
    {
        return new self(
            sprintf('Invalid urgency level [%s]. Allowed values: low, normal, critical.', $urgency)
        );
    }
}
