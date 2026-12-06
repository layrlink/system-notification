<?php

namespace Layrlink\LaravelUbuntuNotifier\Drivers;

use Closure;
use Layrlink\LaravelUbuntuNotifier\Contracts\NotificationDriver;
use Layrlink\LaravelUbuntuNotifier\Drivers\Concerns\RunsProcess;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;

class WindowsDriver implements NotificationDriver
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
        $binary = (string) ($this->config['binary'] ?? 'powershell.exe');
        $appId = (string) ($this->config['app_id'] ?? $this->config['app_name'] ?? 'Laravel.SystemNotifier');
        $image = $message->image ?? $message->icon;

        $titleXml = $this->escapeXml($message->title);
        $bodyXml = $this->escapeXml($message->body);

        if (is_string($image) && $image !== '') {
            $imageXml = $this->escapeXml($image);
            $toastXml = "<toast><visual><binding template=\"ToastImageAndText02\"><image id=\"1\" src=\"{$imageXml}\"/><text id=\"1\">{$titleXml}</text><text id=\"2\">{$bodyXml}</text></binding></visual></toast>";
        } else {
            $toastXml = "<toast><visual><binding template=\"ToastText02\"><text id=\"1\">{$titleXml}</text><text id=\"2\">{$bodyXml}</text></binding></visual></toast>";
        }

        $escapedAppId = str_replace("'", "''", $appId);
        $escapedToastXml = str_replace("'", "''", $toastXml);

        $script = implode('; ', [
            '[Windows.UI.Notifications.ToastNotificationManager, Windows.UI.Notifications, ContentType = WindowsRuntime] | Out-Null',
            '[Windows.Data.Xml.Dom.XmlDocument, Windows.Data.Xml.Dom.XmlDocument, ContentType = WindowsRuntime] | Out-Null',
            "\$xml = New-Object Windows.Data.Xml.Dom.XmlDocument",
            "\$xml.LoadXml('{$escapedToastXml}')",
            "\$toast = New-Object Windows.UI.Notifications.ToastNotification \$xml",
            "[Windows.UI.Notifications.ToastNotificationManager]::CreateToastNotifier('{$escapedAppId}').Show(\$toast)",
        ]);

        return [$binary, '-NoProfile', '-NonInteractive', '-Command', $script];
    }

    protected function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
