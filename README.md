# Laravel System Notification

[![Latest Version on Packagist](https://img.shields.io/packagist/v/layrlink/system-notification.svg?style=flat-square)](https://packagist.org/packages/layrlink/system-notification)
[![PHP Version](https://img.shields.io/packagist/php-v/layrlink/system-notification.svg?style=flat-square)](https://packagist.org/packages/layrlink/system-notification)
[![License](https://img.shields.io/packagist/l/layrlink/system-notification.svg?style=flat-square)](LICENSE)

Send native system notifications across **Ubuntu/Linux**, **macOS**, **Windows**, and **Mobile** from Laravel using a single codebase and API.

## Supported Platforms

| Driver | Platform | Mechanism | Requirements |
| --- | --- | --- | --- |
| `linux` (`ubuntu`) | Ubuntu / Linux | `notify-send` | `libnotify-bin` (`sudo apt install libnotify-bin`) |
| `macos` (`mac`) | macOS | `osascript` or `terminal-notifier` | Built-in `osascript` (or `brew install terminal-notifier` for images) |
| `windows` (`win`) | Windows | PowerShell `ToastNotificationManager` XML | Built-in Windows PowerShell |
| `mobile` (`push`) | iOS / Android | HTTP JSON push webhook | Any push gateway (Expo, FCM proxy, OneSignal, ntfy, custom) |

When `SYSTEM_NOTIFIER_DRIVER=auto` (default), the host OS is detected automatically via `PHP_OS_FAMILY`.

## Requirements

- PHP `^8.2`
- Laravel `10.x`, `11.x`, `12.x`, or `13.x`

## Installation

Install the package via Composer:

```bash
composer require layrlink/system-notification
```

Laravel package auto-discovery will automatically register `SystemNotifierServiceProvider` and the `SystemNotifier` facade.

### Publish Configuration (Optional)

```bash
php artisan vendor:publish --tag=system-notifier-config
```

This publishes `config/system-notifier.php`. You can configure it via environment variables in `.env`:

```dotenv
SYSTEM_NOTIFIER_ENABLED=true
SYSTEM_NOTIFIER_DRIVER=auto
SYSTEM_NOTIFIER_APP_NAME="${APP_NAME}"
SYSTEM_NOTIFIER_URGENCY=normal
SYSTEM_NOTIFIER_ICON=dialog-information
SYSTEM_NOTIFIER_EXPIRE_TIME=5000
SYSTEM_NOTIFIER_THROW_ON_FAILURE=false

# Mobile Push Driver (optional)
MOBILE_NOTIFIER_ENDPOINT=https://push.example.com/notify
MOBILE_NOTIFIER_TOKEN=your-bearer-token
```

## Usage

### 1. One-Liner Helper (`sendNativeNotification`)

```php
// Simple notification (auto-detects Ubuntu/Linux, macOS, or Windows)
sendNativeNotification('Deployment Complete');

// With an image
sendNativeNotification('New Upload', '/path/to/image.png');

// With body, sound, and extra options
sendNativeNotification('Order #1024', '/path/to/product.png', [
    'body' => 'Payment confirmed!',
    'sound' => 'message-new-instant',
]);
```

### 2. Using the `SystemNotifier` Facade

```php
use Layrlink\LaravelUbuntuNotifier\Facades\SystemNotifier;

SystemNotifier::sendNativeNotification('Build Passed', '/path/to/badge.png');

// Convenience severity methods
SystemNotifier::info('Sync Started', 'Importing records...');
SystemNotifier::success('Backup Complete', 'All files archived.');
SystemNotifier::warning('Disk Space Low', 'Only 10% remaining.');
SystemNotifier::error('Queue Failed', 'The default worker stopped.');

// Target a specific platform driver explicitly
SystemNotifier::sendNativeNotification('New Alert', 'https://example.com/icon.png', [
    'driver' => 'mobile',
    'body' => 'Check your dashboard.',
    'data' => ['device_token' => 'expo-push-token'],
]);
```

### 3. Using `NotificationMessage`

Build rich notifications with images, sounds, progress bars, in-place replacement, and interactive action buttons:

```php
use Layrlink\LaravelUbuntuNotifier\Facades\SystemNotifier;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;

$message = NotificationMessage::create('Downloading Backup')
    ->body('50% complete')
    ->image('/path/to/preview.png')
    ->sound('message-new-instant')
    ->progress(50)
    ->resident()
    ->printId();

SystemNotifier::send($message);

// Replace the same notification in-place (Linux/Ubuntu)
$id = (int) SystemNotifier::lastOutput();

SystemNotifier::send(
    NotificationMessage::create('Backup Complete')
        ->body('100% finished')
        ->replaceId($id)
        ->success()
);
```

### 4. Laravel Notification Channel

Use `'system'` (or `'ubuntu'`) in any Laravel `Notification` class:

```php
use Illuminate\Notifications\Notification;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;

class BackupCompleted extends Notification
{
    public function via(object $notifiable): array
    {
        return ['system'];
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

Test notifications directly from the command line:

```bash
php artisan system:notify "Hello" "Sent from Laravel!" --image=/path/to/image.png --driver=auto
```

## Testing

Run the package test suite:

```bash
composer test
```

In your Laravel application's PHPUnit or Pest tests, use `SystemNotifier::fake()` to prevent real OS popups or HTTP requests and assert notifications were sent:

```php
use Layrlink\LaravelUbuntuNotifier\Facades\SystemNotifier;
use Layrlink\LaravelUbuntuNotifier\NotificationMessage;

public function test_it_sends_native_notification(): void
{
    $fake = SystemNotifier::fake();

    sendNativeNotification('Order Shipped', '/tmp/logo.png');

    $fake->assertSent('Order Shipped');
    $fake->assertSent(fn (NotificationMessage $m) => $m->image === '/tmp/logo.png');
    $fake->assertSentCount(1);
}
```

## License

This package is open-sourced software licensed under the [MIT license](LICENSE).
