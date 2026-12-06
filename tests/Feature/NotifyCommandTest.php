<?php

namespace Layrlink\LaravelUbuntuNotifier\Tests\Feature;

use Layrlink\LaravelUbuntuNotifier\Facades\SystemNotifier;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;
use Layrlink\LaravelUbuntuNotifier\Tests\TestCase;

class NotifyCommandTest extends TestCase
{
    public function test_artisan_command_sends_system_notification(): void
    {
        $fake = SystemNotifier::fake();

        $this->artisan('system:notify', [
            'title' => 'Artisan Test',
            'body' => 'Testing from CLI',
            '--urgency' => 'critical',
            '--image' => '/tmp/test.png',
            '--timeout' => '3000',
            '--transient' => true,
        ])
            ->expectsOutput('System notification sent successfully.')
            ->assertExitCode(0);

        $fake->assertSent(function (NotificationMessage $message): bool {
            return $message->title === 'Artisan Test'
                && $message->body === 'Testing from CLI'
                && $message->urgency === 'critical'
                && $message->image === '/tmp/test.png'
                && $message->expireTime === 3000
                && $message->transient === true;
        });
    }

    public function test_legacy_ubuntu_notify_alias_works(): void
    {
        $fake = SystemNotifier::fake();

        $this->artisan('ubuntu:notify', [
            'title' => 'Legacy Alias Test',
        ])
            ->expectsOutput('System notification sent successfully.')
            ->assertExitCode(0);

        $fake->assertSent('Legacy Alias Test');
    }

    public function test_artisan_command_returns_failure_when_notifier_fails(): void
    {
        config()->set('system-notifier.enabled', false);

        $this->artisan('system:notify', [
            'title' => 'Will Fail',
        ])
            ->expectsOutput('Failed to send system notification. Check driver availability and system-notifier configuration.')
            ->assertExitCode(1);
    }
}
