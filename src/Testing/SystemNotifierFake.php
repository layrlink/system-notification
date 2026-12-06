<?php

namespace Layrlink\LaravelUbuntuNotifier\Testing;

use Closure;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;
use Layrlink\LaravelUbuntuNotifier\SystemNotifier;
use PHPUnit\Framework\Assert;

class SystemNotifierFake extends SystemNotifier
{
    /**
     * @var array<int, NotificationMessage>
     */
    protected array $messages = [];

    /**
     * @param array<string, mixed> $options
     */
    public function send(NotificationMessage|string $message, string $body = '', array $options = []): bool
    {
        $this->messages[] = $this->normalizeMessage($message, $body, $options);

        return true;
    }

    /**
     * @param array<string, mixed> $options
     */
    public function sendNativeNotification(
        NotificationMessage|string $message,
        ?string $image = null,
        array $options = [],
    ): bool {
        if ($image !== null && $image !== '') {
            $options['image'] = $image;
        }

        $body = (string) ($options['body'] ?? '');
        $this->messages[] = $this->normalizeMessage($message, $body, $options);

        return true;
    }

    /**
     * @return array<int, NotificationMessage>
     */
    public function sent(?Closure $callback = null): array
    {
        if ($callback === null) {
            return $this->messages;
        }

        return array_values(array_filter(
            $this->messages,
            static fn (NotificationMessage $message): bool => (bool) $callback($message)
        ));
    }

    public function assertSent(Closure|string $callback): void
    {
        if (is_string($callback)) {
            $title = $callback;
            $callback = static fn (NotificationMessage $message): bool => $message->title === $title;
        }

        Assert::assertNotEmpty(
            $this->sent($callback),
            'The expected system notification was not sent.'
        );
    }

    public function assertNotSent(Closure|string $callback): void
    {
        if (is_string($callback)) {
            $title = $callback;
            $callback = static fn (NotificationMessage $message): bool => $message->title === $title;
        }

        Assert::assertEmpty(
            $this->sent($callback),
            'An unexpected system notification was sent.'
        );
    }

    public function assertSentCount(int $count): void
    {
        Assert::assertCount(
            $count,
            $this->messages,
            sprintf('Expected %d system notifications, but %d were sent.', $count, count($this->messages))
        );
    }

    public function assertNothingSent(): void
    {
        $this->assertSentCount(0);
    }
}
