<?php

namespace Layrlink\LaravelUbuntuNotifier\Commands;

use Illuminate\Console\Command;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;
use Layrlink\LaravelUbuntuNotifier\SystemNotifier;

class NotifyCommand extends Command
{
    protected $signature = 'system:notify
        {title : The notification title}
        {body? : Optional notification body}
        {--driver= : Target driver (auto, linux, macos, windows, mobile)}
        {--urgency=normal : Urgency level (low, normal, critical)}
        {--icon= : Icon name or file path}
        {--image= : Image file path or URL}
        {--sound= : Sound name or file path}
        {--timeout= : Expire time in milliseconds}
        {--app-name= : Application name}
        {--category= : Notification category}
        {--transient : Mark the notification as transient}';

    /**
     * @var array<int, string>
     */
    protected $aliases = ['ubuntu:notify'];

    protected $description = 'Send a native system notification (Ubuntu/Linux, macOS, Windows, or Mobile)';

    public function handle(SystemNotifier $notifier): int
    {
        $message = NotificationMessage::create((string) $this->argument('title'))
            ->body((string) ($this->argument('body') ?? ''))
            ->urgency((string) $this->option('urgency'))
            ->transient((bool) $this->option('transient'));

        if ($this->option('icon') !== null) {
            $message->icon((string) $this->option('icon'));
        }

        if ($this->option('image') !== null) {
            $message->image((string) $this->option('image'));
        }

        if ($this->option('sound') !== null) {
            $message->sound((string) $this->option('sound'));
        }

        if ($this->option('timeout') !== null) {
            $message->expireTime((int) $this->option('timeout'));
        }

        if ($this->option('app-name') !== null) {
            $message->appName((string) $this->option('app-name'));
        }

        if ($this->option('category') !== null) {
            $message->category((string) $this->option('category'));
        }

        $options = [];
        if ($this->option('driver') !== null) {
            $options['driver'] = (string) $this->option('driver');
        }

        $sent = $notifier->sendNativeNotification($message, $this->option('image') !== null ? (string) $this->option('image') : null, $options);

        if (! $sent) {
            $this->error('Failed to send system notification. Check driver availability and system-notifier configuration.');

            return self::FAILURE;
        }

        $this->info('System notification sent successfully.');

        return self::SUCCESS;
    }
}
