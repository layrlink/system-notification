<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Enable System Notifier
    |--------------------------------------------------------------------------
    |
    | Set to false to disable notifications globally (e.g., in CI environments).
    |
    */
    'enabled' => env('SYSTEM_NOTIFIER_ENABLED', env('UBUNTU_NOTIFIER_ENABLED', true)),

    /*
    |--------------------------------------------------------------------------
    | Default Driver
    |--------------------------------------------------------------------------
    |
    | Supported: "auto", "linux", "macos", "windows", "mobile", "null"
    | When set to "auto", the driver is detected from PHP_OS_FAMILY.
    |
    */
    'default' => env('SYSTEM_NOTIFIER_DRIVER', 'auto'),

    /*
    |--------------------------------------------------------------------------
    | Application Name & Defaults
    |--------------------------------------------------------------------------
    */
    'app_name' => env('SYSTEM_NOTIFIER_APP_NAME', env('APP_NAME', 'Laravel')),
    'default_urgency' => env('SYSTEM_NOTIFIER_URGENCY', 'normal'),
    'default_icon' => env('SYSTEM_NOTIFIER_ICON', 'dialog-information'),
    'default_expire_time' => env('SYSTEM_NOTIFIER_EXPIRE_TIME', 5000),
    'throw_on_failure' => env('SYSTEM_NOTIFIER_THROW_ON_FAILURE', false),

    /*
    |--------------------------------------------------------------------------
    | OS & Platform Drivers
    |--------------------------------------------------------------------------
    */
    'drivers' => [
        'linux' => [
            'binary' => env('UBUNTU_NOTIFIER_BINARY', 'notify-send'),
        ],

        'macos' => [
            'binary' => env('MACOS_NOTIFIER_BINARY', 'osascript'),
            'terminal_notifier' => env('MACOS_TERMINAL_NOTIFIER_BINARY', null),
        ],

        'windows' => [
            'binary' => env('WINDOWS_NOTIFIER_BINARY', 'powershell.exe'),
            'app_id' => env('WINDOWS_NOTIFIER_APP_ID', 'Laravel.SystemNotifier'),
        ],

        'mobile' => [
            // Supports any HTTP push endpoint (e.g., Expo Push, FCM proxy, OneSignal, ntfy, custom webhook)
            'endpoint' => env('MOBILE_NOTIFIER_ENDPOINT'),
            'token' => env('MOBILE_NOTIFIER_TOKEN'),
            'timeout' => env('MOBILE_NOTIFIER_TIMEOUT', 10),
        ],
    ],
];
