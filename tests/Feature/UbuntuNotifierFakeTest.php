<?php

namespace Layrlink\LaravelUbuntuNotifier\Tests\Feature;

use Layrlink\LaravelUbuntuNotifier\Facades\UbuntuNotifier;
use Layrlink\LaravelUbuntuNotifier\Tests\TestCase;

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
