<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Attendance System Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration settings for the time attendance system
    | similar to ZKTeco biometric time attendance devices.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Working Hours
    |--------------------------------------------------------------------------
    */
    'work_start_time' => env('WORK_START_TIME', '09:00:00'),
    'work_end_time' => env('WORK_END_TIME', '17:00:00'),
    'break_duration' => env('BREAK_DURATION', 60), // minutes
    'grace_period' => env('GRACE_PERIOD', 15), // minutes for late arrival

    /*
    |--------------------------------------------------------------------------
    | Device Communication
    |--------------------------------------------------------------------------
    */
    'default_port' => env('DEVICE_DEFAULT_PORT', 4370),
    'connection_timeout' => env('DEVICE_CONNECTION_TIMEOUT', 30), // seconds
    'sync_interval' => env('DEVICE_SYNC_INTERVAL', 5), // minutes
    'max_retry_attempts' => env('MAX_RETRY_ATTEMPTS', 3),

    /*
    |--------------------------------------------------------------------------
    | Biometric Settings
    |--------------------------------------------------------------------------
    */
    'fingerprint' => [
        'min_quality' => env('FINGERPRINT_MIN_QUALITY', 70),
        'max_templates_per_user' => env('MAX_FINGERPRINT_TEMPLATES', 10),
        'template_format' => env('FINGERPRINT_TEMPLATE_FORMAT', 'iso_19794_2'),
    ],

    'face_recognition' => [
        'min_confidence' => env('FACE_MIN_CONFIDENCE', 0.85),
        'max_templates_per_user' => env('MAX_FACE_TEMPLATES', 3),
        'anti_spoofing' => env('FACE_ANTI_SPOOFING', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | RFID Settings
    |--------------------------------------------------------------------------
    */
    'rfid' => [
        'card_length' => env('RFID_CARD_LENGTH', 8),
        'supported_formats' => explode(',', env('RFID_SUPPORTED_FORMATS', 'wiegand26,wiegand34,em4100')),
        'duplicate_check' => env('RFID_DUPLICATE_CHECK', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Data Processing
    |--------------------------------------------------------------------------
    */
    'auto_process_attendance' => env('AUTO_PROCESS_ATTENDANCE', true),
    'process_interval' => env('ATTENDANCE_PROCESS_INTERVAL', 10), // minutes
    'bulk_process_limit' => env('BULK_PROCESS_LIMIT', 1000),

    /*
    |--------------------------------------------------------------------------
    | Reporting
    |--------------------------------------------------------------------------
    */
    'reports' => [
        'default_timezone' => env('REPORT_TIMEZONE', 'UTC'),
        'date_format' => env('REPORT_DATE_FORMAT', 'Y-m-d'),
        'time_format' => env('REPORT_TIME_FORMAT', 'H:i:s'),
        'export_formats' => ['pdf', 'excel', 'csv'],
        'ssr_format' => [
            'include_employee_details' => true,
            'include_department' => true,
            'include_work_hours' => true,
            'include_exceptions' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    */
    'notifications' => [
        'late_arrival' => env('NOTIFY_LATE_ARRIVAL', true),
        'early_checkout' => env('NOTIFY_EARLY_CHECKOUT', true),
        'absence' => env('NOTIFY_ABSENCE', true),
        'device_offline' => env('NOTIFY_DEVICE_OFFLINE', true),
        'low_storage' => env('NOTIFY_LOW_STORAGE', true),
        'channels' => explode(',', env('NOTIFICATION_CHANNELS', 'email,database')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security
    |--------------------------------------------------------------------------
    */
    'security' => [
        'encryption_enabled' => env('ATTENDANCE_ENCRYPTION', true),
        'encryption_key' => env('ATTENDANCE_ENCRYPTION_KEY'),
        'api_rate_limit' => env('API_RATE_LIMIT', 60), // requests per minute
        'device_authentication' => env('DEVICE_AUTHENTICATION', true),
        'ip_whitelist' => explode(',', env('DEVICE_IP_WHITELIST', '')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage
    |--------------------------------------------------------------------------
    */
    'storage' => [
        'attendance_retention_days' => env('ATTENDANCE_RETENTION_DAYS', 365),
        'backup_enabled' => env('ATTENDANCE_BACKUP_ENABLED', true),
        'backup_frequency' => env('ATTENDANCE_BACKUP_FREQUENCY', 'daily'),
        'backup_retention_days' => env('BACKUP_RETENTION_DAYS', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Integration Settings
    |--------------------------------------------------------------------------
    */
    'integration' => [
        'hr_system' => [
            'enabled' => env('HR_INTEGRATION_ENABLED', false),
            'api_url' => env('HR_SYSTEM_API_URL'),
            'api_key' => env('HR_SYSTEM_API_KEY'),
            'sync_employees' => env('SYNC_EMPLOYEES_TO_HR', false),
        ],
        'payroll' => [
            'enabled' => env('PAYROLL_INTEGRATION_ENABLED', false),
            'api_url' => env('PAYROLL_SYSTEM_API_URL'),
            'api_key' => env('PAYROLL_SYSTEM_API_KEY'),
            'sync_attendance' => env('SYNC_ATTENDANCE_TO_PAYROLL', false),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Device Types Support
    |--------------------------------------------------------------------------
    */
    'supported_devices' => [
        'fingerprint' => [
            'zkco_k20', 'zkco_k40', 'zkco_ma300', 'zkco_mb160',
            'zkco_k14', 'zkco_k21', 'zkco_mb360'
        ],
        'face_recognition' => [
            'zkco_facedepot_7b', 'zkco_facedepot_5b', 'zkco_mb20',
            'zkco_senseface_t1', 'zkco_senseface_t2'
        ],
        'multi_biometric' => [
            'zkco_mb360', 'zkco_mb460', 'zkco_mb560',
            'zkco_uhr200', 'zkco_sensefp_m2'
        ],
        'rfid_only' => [
            'zkco_sc405', 'zkco_sc700', 'zkco_kr500m'
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | API Endpoints Configuration
    |--------------------------------------------------------------------------
    */
    'api' => [
        'version' => 'v1',
        'prefix' => 'api',
        'middleware' => ['api', 'throttle:' . env('API_RATE_LIMIT', 60)],
        'device_authentication' => 'device.auth',
    ],

    /*
    |--------------------------------------------------------------------------
    | Exception Handling
    |--------------------------------------------------------------------------
    */
    'exceptions' => [
        'late_threshold' => env('LATE_THRESHOLD_MINUTES', 15),
        'early_checkout_threshold' => env('EARLY_CHECKOUT_THRESHOLD_MINUTES', 30),
        'overtime_start' => env('OVERTIME_START_HOUR', 18),
        'weekend_detection' => env('WEEKEND_DETECTION', true),
        'holiday_detection' => env('HOLIDAY_DETECTION', true),
    ],
];
