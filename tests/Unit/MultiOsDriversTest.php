<?php

namespace Layrlink\LaravelUbuntuNotifier\Tests\Unit;

use Layrlink\LaravelUbuntuNotifier\Drivers\MacOsDriver;
use Layrlink\LaravelUbuntuNotifier\Drivers\MobileDriver;
use Layrlink\LaravelUbuntuNotifier\Drivers\WindowsDriver;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;
use Layrlink\LaravelUbuntuNotifier\SystemNotifier;
use PHPUnit\Framework\TestCase;

class MultiOsDriversTest extends TestCase
{
    public function test_system_notifier_auto_detects_os_drivers(): void
    {
        $this->assertSame('linux', (new SystemNotifier([], 'Linux'))->resolveDriverName());
        $this->assertSame('macos', (new SystemNotifier([], 'Darwin'))->resolveDriverName());
        $this->assertSame('windows', (new SystemNotifier([], 'Windows'))->resolveDriverName());
        $this->assertSame('null', (new SystemNotifier([], 'FreeBSD'))->resolveDriverName());
    }

    public function test_macos_driver_builds_osascript_and_terminal_notifier_commands(): void
    {
        $osascriptCmd = null;
        $macOsascript = new MacOsDriver([], function (array $cmd) use (&$osascriptCmd): bool {
            $osascriptCmd = $cmd;

            return true;
        });

        $macOsascript->send(
            NotificationMessage::create('Build "Done"')
                ->body('All good')
                ->sound('Glass')
        );

        $this->assertSame([
            'osascript',
            '-e',
            'display notification "All good" with title "Build \\"Done\\"" sound name "Glass"',
        ], $osascriptCmd);

        $tnCmd = null;
        $macTerminalNotifier = new MacOsDriver([
            'terminal_notifier' => '/opt/homebrew/bin/terminal-notifier',
        ], function (array $cmd) use (&$tnCmd): bool {
            $tnCmd = $cmd;

            return true;
        });

        $macTerminalNotifier->send(
            NotificationMessage::create('Image Alert')
                ->body('With preview')
                ->image('/tmp/preview.png')
                ->sound('Ping')
        );

        $this->assertSame([
            '/opt/homebrew/bin/terminal-notifier',
            '-title', 'Image Alert',
            '-message', 'With preview',
            '-contentImage', '/tmp/preview.png',
            '-sound', 'Ping',
        ], $tnCmd);
    }

    public function test_windows_driver_builds_toast_notification_xml_with_image(): void
    {
        $capturedCmd = null;
        $windows = new WindowsDriver([
            'app_id' => 'My.Laravel.App',
        ], function (array $cmd) use (&$capturedCmd): bool {
            $capturedCmd = $cmd;

            return true;
        });

        $windows->send(
            NotificationMessage::create('Order Paid')
                ->body('Invoice #42')
                ->image('C:\\images\\logo.png')
        );

        $this->assertSame('powershell.exe', $capturedCmd[0]);
        $this->assertSame('-Command', $capturedCmd[3]);
        $this->assertStringContainsString('ToastImageAndText02', $capturedCmd[4]);
        $this->assertStringContainsString('C:\\images\\logo.png', $capturedCmd[4]);
        $this->assertStringContainsString('Order Paid', $capturedCmd[4]);
        $this->assertStringContainsString('Invoice #42', $capturedCmd[4]);
        $this->assertStringContainsString('My.Laravel.App', $capturedCmd[4]);
    }

    public function test_mobile_driver_sends_json_payload_with_image_and_bearer_token(): void
    {
        $capturedRequest = null;

        $mobile = new MobileDriver([
            'endpoint' => 'https://push.example.com/notify',
            'token' => 'secret-token',
            'app_name' => 'Laravel Mobile',
        ], function (string $endpoint, array $payload, array $headers) use (&$capturedRequest): array {
            $capturedRequest = compact('endpoint', 'payload', 'headers');

            return ['success' => true, 'output' => '{"id":"msg_1"}', 'status' => 200];
        });

        $sent = $mobile->send(
            NotificationMessage::create('New Message')
                ->body('Hello from Laravel')
                ->image('https://example.com/avatar.png')
                ->data(['device_token' => 'expo-123'])
        );

        $this->assertTrue($sent);
        $this->assertSame('{"id":"msg_1"}', $mobile->lastOutput());
        $this->assertSame('https://push.example.com/notify', $capturedRequest['endpoint']);
        $this->assertContains('Authorization: Bearer secret-token', $capturedRequest['headers']);
        $this->assertSame([
            'title' => 'New Message',
            'body' => 'Hello from Laravel',
            'image' => 'https://example.com/avatar.png',
            'app_name' => 'Laravel Mobile',
            'data' => ['device_token' => 'expo-123'],
        ], $capturedRequest['payload']);
    }
}
