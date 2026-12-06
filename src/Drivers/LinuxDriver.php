<?php

namespace Layrlink\LaravelUbuntuNotifier\Drivers;

use Closure;
use Layrlink\LaravelUbuntuNotifier\Contracts\NotificationDriver;
use Layrlink\LaravelUbuntuNotifier\Drivers\Concerns\RunsProcess;
use Layrlink\LaravelUbuntuNotifier\Exceptions\UbuntuNotificationException;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;

class LinuxDriver implements NotificationDriver
{
    use RunsProcess;

    /**
     * @param array<string, mixed> $config
     * @param (Closure(array<int, string>): bool)|null $processRunner
     */
    public function __construct(
        protected array $config = [],
        ?Closure $processRunner = null,
    ) {
        $this->processRunner = $processRunner;
    }

    public function send(NotificationMessage $message): bool
    {
        $command = $this->buildCommand($message);

        return $this->runCommand($command, (bool) ($this->config['throw_on_failure'] ?? false));
    }

    /**
     * @return array<int, string>
     */
    public function buildCommand(NotificationMessage $message): array
    {
        $binary = (string) ($this->config['binary'] ?? 'notify-send');
        $urgency = $message->urgency ?? ($this->config['default_urgency'] ?? null);
        $icon = $message->icon ?? ($this->config['default_icon'] ?? null);
        $expireTime = $message->expireTime ?? ($this->config['default_expire_time'] ?? null);
        $appName = $message->appName ?? ($this->config['app_name'] ?? null);

        $command = [$binary];

        if (is_string($urgency) && $urgency !== '') {
            if (! in_array($urgency, NotificationMessage::URGENCY_LEVELS, true)) {
                throw UbuntuNotificationException::invalidUrgency($urgency);
            }
            $command[] = '-u';
            $command[] = $urgency;
        }

        if (is_string($icon) && $icon !== '') {
            $command[] = '-i';
            $command[] = $icon;
        }

        if ($expireTime !== null) {
            $command[] = '-t';
            $command[] = (string) $expireTime;
        }

        if (is_string($appName) && $appName !== '') {
            $command[] = '-a';
            $command[] = $appName;
        }

        if (is_string($message->category) && $message->category !== '') {
            $command[] = '-c';
            $command[] = $message->category;
        }

        if ($message->transient) {
            $command[] = '-e';
        }

        if ($message->replaceId !== null) {
            $command[] = '-r';
            $command[] = (string) $message->replaceId;
        }

        if ($message->printId) {
            $command[] = '-p';
        }

        if ($message->wait) {
            $command[] = '-w';
        }

        foreach ($message->hints as $hint) {
            $command[] = '-h';
            $command[] = $hint;
        }

        foreach ($message->actions as $name => $label) {
            $command[] = '-A';
            $command[] = sprintf('%s=%s', $name, $label);
        }

        $command[] = $message->title;

        if ($message->body !== '') {
            $command[] = $message->body;
        }

        return $command;
    }
}
