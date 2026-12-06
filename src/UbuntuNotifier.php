<?php

namespace Layrlink\LaravelUbuntuNotifier;

use Closure;
use Layrlink\LaravelUbuntuNotifier\Drivers\LinuxDriver;

class UbuntuNotifier extends SystemNotifier
{
    /**
     * @param array<string, mixed> $config
     * @param (Closure(array<int, string>): bool)|null $processRunner
     */
    public function __construct(
        array $config = [],
        ?Closure $processRunner = null,
    ) {
        $config['default'] = $config['default'] ?? 'linux';

        parent::__construct($config);

        if ($processRunner !== null) {
            $this->extend('linux', new LinuxDriver($config, $processRunner));
        }
    }

    /**
     * @return array<int, string>
     */
    public function buildCommand(NotificationMessage $message): array
    {
        /** @var LinuxDriver $driver */
        $driver = $this->driver('linux');

        return $driver->buildCommand($message);
    }
}
