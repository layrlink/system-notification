<?php

namespace Layrlink\LaravelUbuntuNotifier\Drivers;

use Closure;
use Layrlink\LaravelUbuntuNotifier\Contracts\NotificationDriver;
use Layrlink\LaravelUbuntuNotifier\Drivers\Concerns\RunsProcess;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;

class MacOsDriver implements NotificationDriver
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
        $terminalNotifier = $this->config['terminal_notifier'] ?? null;

        if (is_string($terminalNotifier) && $terminalNotifier !== '') {
            return $this->buildTerminalNotifierCommand($terminalNotifier, $message);
        }

        return $this->buildOsascriptCommand($message);
    }

    /**
     * @return array<int, string>
     */
    protected function buildTerminalNotifierCommand(string $binary, NotificationMessage $message): array
    {
        $command = [
            $binary,
            '-title', $message->title,
            '-message', $message->body !== '' ? $message->body : $message->title,
        ];

        $image = $message->image ?? $message->icon;
        if (is_string($image) && $image !== '') {
            $command[] = '-contentImage';
            $command[] = $image;
        }

        if (is_string($message->sound) && $message->sound !== '') {
            $command[] = '-sound';
            $command[] = $message->sound;
        }

        return $command;
    }

    /**
     * @return array<int, string>
     */
    protected function buildOsascriptCommand(NotificationMessage $message): array
    {
        $binary = (string) ($this->config['binary'] ?? 'osascript');
        $body = $this->escapeAppleScript($message->body !== '' ? $message->body : $message->title);
        $title = $this->escapeAppleScript($message->title);

        $script = sprintf('display notification "%s" with title "%s"', $body, $title);

        if (is_string($message->sound) && $message->sound !== '') {
            $script .= sprintf(' sound name "%s"', $this->escapeAppleScript($message->sound));
        }

        return [$binary, '-e', $script];
    }

    protected function escapeAppleScript(string $value): string
    {
        return str_replace(['\\', '"'], ['\\\\', '\\"'], $value);
    }
}
