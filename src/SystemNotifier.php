<?php

namespace Layrlink\LaravelUbuntuNotifier;

use Closure;
use InvalidArgumentException;
use Layrlink\LaravelUbuntuNotifier\Contracts\NotificationDriver;
use Layrlink\LaravelUbuntuNotifier\Drivers\LinuxDriver;
use Layrlink\LaravelUbuntuNotifier\Drivers\MacOsDriver;
use Layrlink\LaravelUbuntuNotifier\Drivers\MobileDriver;
use Layrlink\LaravelUbuntuNotifier\Drivers\NullDriver;
use Layrlink\LaravelUbuntuNotifier\Drivers\WindowsDriver;

class SystemNotifier
{
    /**
     * @var array<string, NotificationDriver>
     */
    protected array $drivers = [];

    protected ?string $lastOutput = null;

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(
        protected array $config = [],
        protected ?string $osFamily = null,
    ) {}

    public function lastOutput(): ?string
    {
        return $this->lastOutput;
    }

    /**
     * Send a native notification on the active OS or platform driver.
     *
     * @param array<string, mixed> $options
     */
    public function sendNativeNotification(
        NotificationMessage|string $message,
        ?string $image = null,
        array $options = [],
    ): bool {
        $driverName = isset($options['driver']) ? (string) $options['driver'] : null;

        if ($image !== null && $image !== '') {
            $options['image'] = $image;
        }

        $body = (string) ($options['body'] ?? '');
        $normalized = $this->normalizeMessage($message, $body, $options);

        return $this->sendMessage($normalized, $driverName);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function send(NotificationMessage|string $message, string $body = '', array $options = []): bool
    {
        $driverName = isset($options['driver']) ? (string) $options['driver'] : null;
        $normalized = $this->normalizeMessage($message, $body, $options);

        return $this->sendMessage($normalized, $driverName);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function info(string $title, string $body = '', array $options = []): bool
    {
        return $this->send($title, $body, array_merge([
            'urgency' => 'normal',
            'icon' => 'dialog-information',
        ], $options));
    }

    /**
     * @param array<string, mixed> $options
     */
    public function success(string $title, string $body = '', array $options = []): bool
    {
        return $this->send($title, $body, array_merge([
            'urgency' => 'normal',
            'icon' => 'emblem-default',
        ], $options));
    }

    /**
     * @param array<string, mixed> $options
     */
    public function warning(string $title, string $body = '', array $options = []): bool
    {
        return $this->send($title, $body, array_merge([
            'urgency' => 'normal',
            'icon' => 'dialog-warning',
        ], $options));
    }

    /**
     * @param array<string, mixed> $options
     */
    public function error(string $title, string $body = '', array $options = []): bool
    {
        return $this->send($title, $body, array_merge([
            'urgency' => 'critical',
            'icon' => 'dialog-error',
        ], $options));
    }

    public function driver(?string $name = null): NotificationDriver
    {
        $resolved = $this->resolveDriverName($name);

        if (! isset($this->drivers[$resolved])) {
            $this->drivers[$resolved] = $this->createDriver($resolved);
        }

        return $this->drivers[$resolved];
    }

    public function extend(string $name, NotificationDriver $driver): self
    {
        $this->drivers[$this->normalizeDriverAlias($name)] = $driver;

        return $this;
    }

    public function resolveDriverName(?string $name = null): string
    {
        $requested = $name ?? (string) ($this->config['default'] ?? 'auto');

        if ($requested === 'auto' || $requested === '') {
            $os = $this->osFamily ?? PHP_OS_FAMILY;

            return match ($os) {
                'Linux' => 'linux',
                'Darwin' => 'macos',
                'Windows' => 'windows',
                default => 'null',
            };
        }

        return $this->normalizeDriverAlias($requested);
    }

    protected function normalizeDriverAlias(string $name): string
    {
        return match (strtolower($name)) {
            'ubuntu', 'linux' => 'linux',
            'mac', 'macos', 'darwin' => 'macos',
            'win', 'windows' => 'windows',
            'mobile', 'push' => 'mobile',
            'null' => 'null',
            default => strtolower($name),
        };
    }

    protected function createDriver(string $name): NotificationDriver
    {
        $shared = [
            'app_name' => $this->config['app_name'] ?? 'Laravel',
            'default_urgency' => $this->config['default_urgency'] ?? 'normal',
            'default_icon' => $this->config['default_icon'] ?? 'dialog-information',
            'default_expire_time' => $this->config['default_expire_time'] ?? 5000,
            'throw_on_failure' => $this->config['throw_on_failure'] ?? false,
        ];

        $driverConfig = array_merge(
            $shared,
            (array) ($this->config['drivers'][$name] ?? [])
        );

        if ($name === 'linux' && ! isset($driverConfig['binary']) && isset($this->config['binary'])) {
            $driverConfig['binary'] = $this->config['binary'];
        }

        return match ($name) {
            'linux' => new LinuxDriver($driverConfig),
            'macos' => new MacOsDriver($driverConfig),
            'windows' => new WindowsDriver($driverConfig),
            'mobile' => new MobileDriver($driverConfig),
            'null' => new NullDriver(),
            default => throw new InvalidArgumentException("Unsupported notification driver [{$name}]."),
        };
    }

    protected function sendMessage(NotificationMessage $message, ?string $driverName = null): bool
    {
        $this->lastOutput = null;

        if (! ($this->config['enabled'] ?? true)) {
            return false;
        }

        $driver = $this->driver($driverName);
        $sent = $driver->send($message);
        $this->lastOutput = $driver->lastOutput();

        return $sent;
    }

    /**
     * @param array<string, mixed> $options
     */
    protected function normalizeMessage(NotificationMessage|string $message, string $body, array $options): NotificationMessage
    {
        if ($message instanceof NotificationMessage) {
            if (isset($options['image']) && $options['image'] !== null) {
                $message->image((string) $options['image']);
            }

            return $message;
        }

        $notification = UbuntuMessage::create($message)->body($body);

        if (isset($options['urgency'])) {
            $notification->urgency((string) $options['urgency']);
        }

        if (array_key_exists('icon', $options)) {
            $notification->icon($options['icon'] !== null ? (string) $options['icon'] : null);
        }

        if (isset($options['image']) && $options['image'] !== null) {
            $notification->image((string) $options['image']);
        }

        if (array_key_exists('expire_time', $options)) {
            $notification->expireTime($options['expire_time'] !== null ? (int) $options['expire_time'] : null);
        }

        if (array_key_exists('app_name', $options)) {
            $notification->appName($options['app_name'] !== null ? (string) $options['app_name'] : null);
        }

        if (array_key_exists('category', $options)) {
            $notification->category($options['category'] !== null ? (string) $options['category'] : null);
        }

        if (isset($options['transient'])) {
            $notification->transient((bool) $options['transient']);
        }

        if (isset($options['sound'])) {
            $notification->sound((string) $options['sound']);
        }

        if (isset($options['progress'])) {
            $notification->progress((int) $options['progress']);
        }

        if (array_key_exists('replace_id', $options)) {
            $notification->replaceId($options['replace_id'] !== null ? (int) $options['replace_id'] : null);
        }

        if (isset($options['print_id'])) {
            $notification->printId((bool) $options['print_id']);
        }

        if (isset($options['wait'])) {
            $notification->wait((bool) $options['wait']);
        }

        if (isset($options['actions']) && is_array($options['actions'])) {
            foreach ($options['actions'] as $name => $label) {
                $notification->action((string) $name, (string) $label);
            }
        }

        if (isset($options['data']) && is_array($options['data'])) {
            $notification->data($options['data']);
        }

        return $notification;
    }
}
