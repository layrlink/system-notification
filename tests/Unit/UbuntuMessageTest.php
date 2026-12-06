<?php

namespace Layrlink\LaravelUbuntuNotifier\Tests\Unit;

use Layrlink\LaravelUbuntuNotifier\Exceptions\UbuntuNotificationException;
use Layrlink\LaravelUbuntuNotifier\UbuntuMessage;
use PHPUnit\Framework\TestCase;

class UbuntuMessageTest extends TestCase
{
    public function test_it_builds_a_message_fluently(): void
    {
        $message = UbuntuMessage::create('Build Complete')
            ->body('All 42 tests passed.')
            ->critical()
            ->icon('emblem-default')
            ->expireTime(3000)
            ->appName('CI Runner')
            ->category('build.finished')
            ->transient();

        $this->assertSame('Build Complete', $message->title);
        $this->assertSame('All 42 tests passed.', $message->body);
        $this->assertSame('critical', $message->urgency);
        $this->assertSame('emblem-default', $message->icon);
        $this->assertSame(3000, $message->expireTime);
        $this->assertSame('CI Runner', $message->appName);
        $this->assertSame('build.finished', $message->category);
        $this->assertTrue($message->transient);
    }

    public function test_it_throws_exception_for_invalid_urgency(): void
    {
        $this->expectException(UbuntuNotificationException::class);

        UbuntuMessage::create('Alert')->urgency('extreme');
    }
}
