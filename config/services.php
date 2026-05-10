<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URL', '/auth/google/callback'),
    ],

    'tripay' => [
        'api_key' => env('TRIPAY_API_KEY', ''),
        'private_key' => env('TRIPAY_PRIVATE_KEY', ''),
        'merchant_code' => env('TRIPAY_MERCHANT_CODE', ''),
        'sandbox' => !((bool) env('TRIPAY_IS_PRODUCTION', false)),
        // Only allow QRIS payment channel
        'allowed_channels' => env('TRIPAY_ALLOWED_CHANNELS', 'QRIS'),
    ],

    'cashify' => [
    'api_key'         => env('CASHIFY_API_KEY', ''),
    'api_secret'      => env('CASHIFY_API_SECRET', ''),      // TAMBAHKAN INI
    'qris_id'         => env('CASHIFY_QRIS_ID', ''),
    'base_url'        => env('CASHIFY_BASE_URL', 'https://cashify.my.id'),
    'package_ids'     => array_map('trim', explode(',', env('CASHIFY_PACKAGE_IDS', 'id.dana'))),
    'expired_minutes' => (int) env('CASHIFY_EXPIRED_MINUTES', 15),
    ],

    /*
    |--------------------------------------------------------------------------
    | WhatsApp Gateway
    |--------------------------------------------------------------------------
    | Providers: fonnte, wablas, woowa, starsender
    */
    'whatsapp' => [
        'provider' => env('WHATSAPP_PROVIDER', 'fonnte'),
        'api_key' => env('WHATSAPP_API_KEY', ''),
        'sender' => env('WHATSAPP_SENDER', ''),
        'admin_phone' => env('WA_ADMIN_PHONE', ''),
        'enabled' => env('WHATSAPP_ENABLED', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | OVO Direct Mutation
    |--------------------------------------------------------------------------
    */
    'ovo' => [
        'phone' => env('OVO_PHONE', ''),
        'access_token' => env('OVO_ACCESS_TOKEN', ''),
        'enabled' => env('OVO_ENABLED', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | GoPay Direct Mutation
    |--------------------------------------------------------------------------
    */
    'gopay' => [
        'phone' => env('GOPAY_PHONE', ''),
        'access_token' => env('GOPAY_ACCESS_TOKEN', ''),
        'enabled' => env('GOPAY_ENABLED', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Vendor Product Sync
    |--------------------------------------------------------------------------
    | Providers: digiflazz, vip-reseller, custom
    */
    'vendor' => [
        'provider' => env('VENDOR_PROVIDER', 'digiflazz'),
        'api_key' => env('VENDOR_API_KEY', ''),
        'username' => env('VENDOR_USERNAME', ''),
        'api_url' => env('VENDOR_API_URL', ''),
        'markup_percent' => env('VENDOR_MARKUP_PERCENT', 10),
        'auto_sync' => env('VENDOR_AUTO_SYNC', false),
    ],
];