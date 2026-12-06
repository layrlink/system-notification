<?php

namespace Layrlink\LaravelUbuntuNotifier\Tests\Unit;

use Layrlink\LaravelUbuntuNotifier\Exceptions\UbuntuNotificationException;
use Layrlink\LaravelUbuntuNotifier\UbuntuMessage;
use Layrlink\LaravelUbuntuNotifier\UbuntuNotifier;
use PHPUnit\Framework\TestCase;

class UbuntuNotifierTest extends TestCase
{
    public function test_it_builds_notify_send_command_with_defaults_and_message_options(): void
    {
        $capturedCommand = null;

        $notifier = new UbuntuNotifier([
            'enabled' => true,
            'binary' => '/usr/bin/notify-send',
            'app_name' => 'Laravel App',
            'default_urgency' => 'normal',
            'default_icon' => 'dialog-information',
            'default_expire_time' => 5000,
        ], function (array $command) use (&$capturedCommand): bool {
            $capturedCommand = $command;

            return true;
        });

        $result = $notifier->send('Deployment', 'Production is live.');

        $this->assertTrue($result);
        $this->assertSame([
            '/usr/bin/notify-send',
            '-u', 'normal',
            '-i', 'dialog-information',
            '-t', '5000',
            '-a', 'Laravel App',
            'Deployment',
            'Production is live.',
        ], $capturedCommand);
    }

    public function test_it_respects_helper_methods_and_transient_flag(): void
    {
        $capturedCommand = null;

        $notifier = new UbuntuNotifier([
            'enabled' => true,
            'binary' => 'notify-send',
        ], function (array $command) use (&$capturedCommand): bool {
            $capturedCommand = $command;

            return true;
        });

        $notifier->error('Queue Failed', 'Job timed out', ['transient' => true]);

        $this->assertSame([
            'notify-send',
            '-u', 'critical',
            '-i', 'dialog-error',
            '-e',
            'Queue Failed',
            'Job timed out',
        ], $capturedCommand);
    }

    public function test_it_builds_command_with_images_hints_replace_id_and_actions(): void
    {
        $capturedCommand = null;

        $notifier = new UbuntuNotifier([
            'enabled' => true,
            'binary' => 'notify-send',
        ], function (array $command) use (&$capturedCommand): bool {
            $capturedCommand = $command;

            return true;
        });

        $message = UbuntuMessage::create('Downloading')
            ->body('50% complete')
            ->icon('/path/to/icon.png')
            ->image('/path/to/preview.png')
            ->sound('message-new-instant')
            ->progress(50)
            ->resident()
            ->replaceId(42)
            ->printId()
            ->wait()
            ->action('open', 'Open File')
            ->action('dismiss', 'Dismiss');

        $notifier->send($message);

        $this->assertSame([
            'notify-send',
            '-i', '/path/to/icon.png',
            '-r', '42',
            '-p',
            '-w',
            '-h', 'string:image-path:/path/to/preview.png',
            '-h', 'string:sound-name:message-new-instant',
            '-h', 'int:value:50',
            '-h', 'boolean:resident:true',
            '-A', 'open=Open File',
            '-A', 'dismiss=Dismiss',
            'Downloading',
            '50% complete',
        ], $capturedCommand);
    }

    public function test_it_returns_false_when_disabled(): void
    {
        $called = false;

        $notifier = new UbuntuNotifier([
            'enabled' => false,
        ], function () use (&$called): bool {
            $called = true;

            return true;
        });

        $this->assertFalse($notifier->send(UbuntuMessage::create('Disabled')));
        $this->assertFalse($called);
    }

    public function test_it_returns_false_silently_when_binary_is_missing_and_throw_on_failure_is_false(): void
    {
        $notifier = new UbuntuNotifier([
            'enabled' => true,
            'binary' => '/nonexistent/notify-send-binary',
            'throw_on_failure' => false,
        ]);

        $this->assertFalse($notifier->send('Test'));
    }

    public function test_it_throws_exception_when_binary_fails_and_throw_on_failure_is_true(): void
    {
        $notifier = new UbuntuNotifier([
            'enabled' => true,
            'binary' => '/nonexistent/notify-send-binary',
            'throw_on_failure' => true,
        ]);

        $this->expectException(UbuntuNotificationException::class);

        $notifier->send('Test');
    }
}
