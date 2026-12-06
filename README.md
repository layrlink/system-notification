# Laravel System Notifier (Multi-OS)

Send native system notifications across **Ubuntu/Linux**, **macOS**, **Windows**, and **Mobile** from Laravel using a single codebase and API.

## Supported Platforms

| Driver | Platform | Mechanism |
| --- | --- | --- |
| `linux` (`ubuntu`) | Ubuntu / Linux | `notify-send` (`libnotify-bin`) |
| `macos` (`mac`) | macOS | `osascript` or `terminal-notifier` |
| `windows` (`win`) | Windows | PowerShell `ToastNotificationManager` XML |
| `mobile` (`push`) | iOS / Android | HTTP JSON push webhook (Expo, FCM proxy, OneSignal, ntfy, custom) |

When `SYSTEM_NOTIFIER_DRIVER=auto` (default), the package automatically detects the host OS via `PHP_OS_FAMILY`.

## Installation

### From a Local Path

In your Laravel app's `composer.json`:

```json
"repositories": [
    {
        "type": "path",
        "url": "/home/godwin/Downloads/laravel-system-notifier"
    }
]
```

```bash
composer require layrlink/system-notification:@dev
```

### Publish Configuration (Optional)

```bash
php artisan vendor:publish --tag=system-notifier-config
```

## Quick Usage

### 1. One-Liner Helper (`sendNativeNotification`)

```php
// Simple notification (auto-detects Ubuntu/Linux, macOS, or Windows)
sendNativeNotification('Deployment Complete');

// With an image
sendNativeNotification('New Upload', '/path/to/image.png');

// With body and extra options
sendNativeNotification('Order #1024', '/path/to/product.png', [
    'body' => 'Payment confirmed!',
    'sound' => 'message-new-instant',
]);
```

### 2. Using the `SystemNotifier` Facade

```php
use Layrlink\LaravelUbuntuNotifier\Facades\SystemNotifier;

SystemNotifier::sendNativeNotification('Build Passed', '/path/to/badge.png');

// Target a specific platform driver explicitly
SystemNotifier::sendNativeNotification('New Alert', 'https://example.com/icon.png', [
    'driver' => 'mobile',
    'body' => 'Check your dashboard.',
    'data' => ['device_token' => 'expo-push-token'],
]);
```

### 3. Using `NotificationMessage`

```php
use Layrlink\LaravelUbuntuNotifier\Facades\SystemNotifier;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;

$message = NotificationMessage::create('Downloading Backup')
    ->body('50% complete')
    ->image('/path/to/preview.png')
    ->sound('message-new-instant')
    ->progress(50)
    ->resident();

SystemNotifier::send($message);
```

### 4. Laravel Notification Channel

```php
use Illuminate\Notifications\Notification;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;

class BackupCompleted extends Notification
{
    public function via(object $notifiable): array
    {
        return ['system']; // or 'ubuntu'
    }

    public function toSystem(object $notifiable): NotificationMessage
    {
        return NotificationMessage::create('Backup Complete')
            ->body('Database snapshot saved.')
            ->image('/path/to/check.png')
            ->success();
    }
}
```

### 5. Artisan Command

```bash
php artisan system:notify "Hello" "Sent from Laravel!" --image=/path/to/image.png --driver=auto
```

## Testing

```bash
vendor/bin/phpunit
```

In your Laravel app tests, use `SystemNotifier::fake()`:

```php
use Layrlink\LaravelUbuntuNotifier\Facades\SystemNotifier;

$fake = SystemNotifier::fake();

sendNativeNotification('Hello', '/tmp/logo.png');

$fake->assertSent('Hello');
$fake->assertSentCount(1);
```
