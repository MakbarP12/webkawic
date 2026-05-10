<?php

/**
 * Branding Configuration
 * 
 * Ubah nilai di .env untuk menyesuaikan tampilan website.
 * Atau langsung ubah default value di bawah ini.
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Nama Website
    |--------------------------------------------------------------------------
    | Nama yang ditampilkan di navbar, footer, dan title.
    */
    'name' => env('SITE_NAME', 'GAMERSTORE'),

    /*
    |--------------------------------------------------------------------------
    | Tagline
    |--------------------------------------------------------------------------
    */
    'tagline' => env('SITE_TAGLINE', 'Marketplace Akun Premium Terpercaya'),

    /*
    |--------------------------------------------------------------------------
    | Logo (URL or path)
    |--------------------------------------------------------------------------
    | Jika diisi, logo image akan ditampilkan di navbar alih-alih text.
    | Biarkan kosong untuk menggunakan text logo.
    */
    'logo' => env('SITE_LOGO', ''),

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    */
    'favicon' => env('SITE_FAVICON', '/favicon.ico'),

    /*
    |--------------------------------------------------------------------------
    | Warna Utama (Primary Color)
    |--------------------------------------------------------------------------
    | Pilihan: 'indigo', 'blue', 'purple', 'cyan', 'emerald', 'rose', 'amber'
    | Ini mengontrol warna aksen di seluruh website.
    */
    'primary_color' => env('SITE_PRIMARY_COLOR', 'indigo'),

    /*
    |--------------------------------------------------------------------------
    | Color Codes per Theme
    |--------------------------------------------------------------------------
    | Mapping warna untuk setiap pilihan primary_color.
    | Digunakan secara internal. Tidak perlu diubah kecuali menambah warna baru.
    */
    'colors' => [
        'indigo' => [
            'primary' => '#6366f1',
            'primary_hover' => '#818cf8',
            'primary_dark' => '#4f46e5',
            'primary_glow' => 'rgba(99, 102, 241, 0.3)',
            'tw_class' => 'indigo',
        ],
        'blue' => [
            'primary' => '#3b82f6',
            'primary_hover' => '#60a5fa',
            'primary_dark' => '#2563eb',
            'primary_glow' => 'rgba(59, 130, 246, 0.3)',
            'tw_class' => 'blue',
        ],
        'purple' => [
            'primary' => '#a855f7',
            'primary_hover' => '#c084fc',
            'primary_dark' => '#9333ea',
            'primary_glow' => 'rgba(168, 85, 247, 0.3)',
            'tw_class' => 'purple',
        ],
        'cyan' => [
            'primary' => '#06b6d4',
            'primary_hover' => '#22d3ee',
            'primary_dark' => '#0891b2',
            'primary_glow' => 'rgba(6, 182, 212, 0.3)',
            'tw_class' => 'cyan',
        ],
        'emerald' => [
            'primary' => '#10b981',
            'primary_hover' => '#34d399',
            'primary_dark' => '#059669',
            'primary_glow' => 'rgba(16, 185, 129, 0.3)',
            'tw_class' => 'emerald',
        ],
        'rose' => [
            'primary' => '#f43f5e',
            'primary_hover' => '#fb7185',
            'primary_dark' => '#e11d48',
            'primary_glow' => 'rgba(244, 63, 94, 0.3)',
            'tw_class' => 'rose',
        ],
        'amber' => [
            'primary' => '#f59e0b',
            'primary_hover' => '#fbbf24',
            'primary_dark' => '#d97706',
            'primary_glow' => 'rgba(245, 158, 11, 0.3)',
            'tw_class' => 'amber',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Social Links
    |--------------------------------------------------------------------------
    */
    'social' => [
        'whatsapp' => env('SOCIAL_WHATSAPP', ''),
        'instagram' => env('SOCIAL_INSTAGRAM', ''),
        'discord' => env('SOCIAL_DISCORD', ''),
        'telegram' => env('SOCIAL_TELEGRAM', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Footer Text
    |--------------------------------------------------------------------------
    */
    'footer_text' => env('SITE_FOOTER', 'All rights reserved.'),

    /*
    |--------------------------------------------------------------------------
    | Contact Email
    |--------------------------------------------------------------------------
    */
    'contact_email' => env('SITE_CONTACT_EMAIL', 'support@gamerstore.id'),

];
