<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Enable Ubuntu Notifier
    |--------------------------------------------------------------------------
    |
    | Set this to false to disable sending desktop notifications (for example,
    | in headless production or CI environments).
    |
    */
    'enabled' => env('UBUNTU_NOTIFIER_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Notify-Send Binary
    |--------------------------------------------------------------------------
    |
    | The path or command name for the `notify-send` binary on Ubuntu.
    |
    */
    'binary' => env('UBUNTU_NOTIFIER_BINARY', 'notify-send'),

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | The application name passed to notify-send (-a). Defaults to APP_NAME.
    |
    */
    'app_name' => env('UBUNTU_NOTIFIER_APP_NAME', env('APP_NAME', 'Laravel')),

    /*
    |--------------------------------------------------------------------------
    | Default Urgency
    |--------------------------------------------------------------------------
    |
    | Supported values: "low", "normal", "critical".
    |
    */
    'default_urgency' => env('UBUNTU_NOTIFIER_URGENCY', 'normal'),

    /*
    |--------------------------------------------------------------------------
    | Default Icon
    |--------------------------------------------------------------------------
    |
    | A Freedesktop icon name (e.g., "dialog-information") or an absolute
    | path to an icon file. Set to null for no default icon.
    |
    */
    'default_icon' => env('UBUNTU_NOTIFIER_ICON', 'dialog-information'),

    /*
    |--------------------------------------------------------------------------
    | Default Expire Time (ms)
    |--------------------------------------------------------------------------
    |
    | Duration in milliseconds before the notification expires. Set to null
    | to use the desktop environment's default timeout.
    |
    */
    'default_expire_time' => env('UBUNTU_NOTIFIER_EXPIRE_TIME', 5000),

    /*
    |--------------------------------------------------------------------------
    | Throw On Failure
    |--------------------------------------------------------------------------
    |
    | When true, an UbuntuNotificationException will be thrown if notify-send
    | fails or is unavailable. When false, failures return false silently.
    |
    */
    'throw_on_failure' => env('UBUNTU_NOTIFIER_THROW_ON_FAILURE', false),
];
