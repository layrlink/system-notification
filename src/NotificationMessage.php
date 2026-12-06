<?php

namespace Layrlink\LaravelUbuntuNotifier;

use Layrlink\LaravelUbuntuNotifier\Exceptions\UbuntuNotificationException;

class NotificationMessage
{
    public const array URGENCY_LEVELS = ['low', 'normal', 'critical'];

    public string $title;

    public string $body = '';

    public ?string $urgency = null;

    public ?string $icon = null;

    public ?string $image = null;

    public ?int $expireTime = null;

    public ?string $appName = null;

    public ?string $category = null;

    public ?string $sound = null;

    public bool $soundIsFile = false;

    public bool $transient = false;

    public ?int $replaceId = null;

    public bool $printId = false;

    public bool $wait = false;

    /**
     * @var array<int, string>
     */
    public array $hints = [];

    /**
     * @var array<string, string>
     */
    public array $actions = [];

    /**
     * Extra payload for mobile push notifications (e.g. device token, topic, custom data).
     *
     * @var array<string, mixed>
     */
    public array $data = [];

    public function __construct(string $title = '')
    {
        $this->title = $title;
    }

    public static function create(string $title = ''): static
    {
        return new static($title);
    }

    public function title(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function body(string $body): static
    {
        $this->body = $body;

        return $this;
    }

    public function urgency(string $urgency): static
    {
        if (! in_array($urgency, self::URGENCY_LEVELS, true)) {
            throw UbuntuNotificationException::invalidUrgency($urgency);
        }

        $this->urgency = $urgency;

        return $this;
    }

    public function low(): static
    {
        return $this->urgency('low');
    }

    public function normal(): static
    {
        return $this->urgency('normal');
    }

    public function critical(): static
    {
        return $this->urgency('critical');
    }

    public function info(): static
    {
        return $this->normal()->icon('dialog-information');
    }

    public function success(): static
    {
        return $this->normal()->icon('emblem-default');
    }

    public function warning(): static
    {
        return $this->normal()->icon('dialog-warning');
    }

    public function error(): static
    {
        return $this->critical()->icon('dialog-error');
    }

    public function icon(?string $icon): static
    {
        $this->icon = $icon;

        return $this;
    }

    /**
     * Attach an image file path or URL.
     */
    public function image(?string $path): static
    {
        $this->image = $path;

        if ($path !== null && $path !== '') {
            $this->hint('string', 'image-path', $path);
        }

        return $this;
    }

    public function expireTime(?int $milliseconds): static
    {
        $this->expireTime = $milliseconds;

        return $this;
    }

    public function appName(?string $appName): static
    {
        $this->appName = $appName;

        return $this;
    }

    public function category(?string $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function transient(bool $transient = true): static
    {
        $this->transient = $transient;

        return $this;
    }

    public function resident(bool $resident = true): static
    {
        return $this->hint('boolean', 'resident', $resident ? 'true' : 'false');
    }

    public function sound(string $sound, bool $isFile = false): static
    {
        $this->sound = $sound;
        $this->soundIsFile = $isFile;

        return $this->hint('string', $isFile ? 'sound-file' : 'sound-name', $sound);
    }

    public function progress(int $percentage): static
    {
        $clamped = max(0, min(100, $percentage));

        return $this->hint('int', 'value', $clamped);
    }

    public function hint(string $type, string $name, string|int|float|bool $value): static
    {
        $formattedValue = is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
        $this->hints[] = sprintf('%s:%s:%s', $type, $name, $formattedValue);

        return $this;
    }

    public function replaceId(?int $id): static
    {
        $this->replaceId = $id;

        return $this;
    }

    public function printId(bool $printId = true): static
    {
        $this->printId = $printId;

        return $this;
    }

    public function wait(bool $wait = true): static
    {
        $this->wait = $wait;

        return $this;
    }

    public function action(string $name, string $label): static
    {
        $this->actions[$name] = $label;

        return $this;
    }

    /**
     * Attach extra data (e.g. mobile push token, topic, or custom metadata).
     *
     * @param array<string, mixed> $data
     */
    public function data(array $data): static
    {
        $this->data = array_merge($this->data, $data);

        return $this;
    }
}
