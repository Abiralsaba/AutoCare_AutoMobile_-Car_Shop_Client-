<?php

return [
    'phone' => env('AUTOCARE_PHONE', '01711153251'),
    'secondary_phone' => env('AUTOCARE_SECONDARY_PHONE', '01796762323'),
    'address' => env('AUTOCARE_ADDRESS', 'Baridhara J Block, Road No. 18, Shed No. 6, Dhaka, Bangladesh'),
    'logo' => env('AUTOCARE_LOGO'),
    'require_admin_mfa' => (bool) env('AUTOCARE_ADMIN_MFA_REQUIRED', false),
    'cod' => (bool) env('AUTOCARE_COD', true),
    'shipping_minor' => (int) env('AUTOCARE_SHIPPING_MINOR', 0),
    'indexable' => (bool) env('AUTOCARE_INDEXABLE', false),
    'search_console' => env('AUTOCARE_SEARCH_CONSOLE'),
    'tracking_enabled' => (bool) env('AUTOCARE_TRACKING_ENABLED', false),
    'analytics' => env('AUTOCARE_ANALYTICS'),
    'pixel' => env('AUTOCARE_PIXEL'),
    'workshop_email' => env('AUTOCARE_WORKSHOP_EMAIL'),
    'feed_enabled' => (bool) env('AUTOCARE_FEED_ENABLED', false),
];
