<?php

namespace Layrlink\SystemNotifier\Tests\Feature;

use Layrlink\SystemNotifier\Facades\UbuntuNotifier;
use Layrlink\SystemNotifier\Tests\TestCase;

class UbuntuNotifierFakeTest extends TestCase
{
    public function test_facade_fake_records_and_asserts_notifications(): void
    {
        $fake = UbuntuNotifier::fake();

        $fake->assertNothingSent();

        UbuntuNotifier::info('First', 'Hello');
        UbuntuNotifier::warning('Second', 'Careful');

        $fake->assertSentCount(2);
        $fake->assertSent('First');
        $fake->assertSent('Second');
        $fake->assertNotSent('Third');
    }
}
