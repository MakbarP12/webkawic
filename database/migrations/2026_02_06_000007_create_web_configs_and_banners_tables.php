<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Settings / Web Configs table
        Schema::create('web_configs', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, color, boolean, image, textarea, number, json
            $table->string('group')->default('general'); // general, colors, layout, seo, social
            $table->string('label')->nullable(); // Human-readable label
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // Banners table
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('image_path');
            $table->string('link_url')->nullable();
            $table->string('button_text')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
        });

        // Seed default settings
        $this->seedDefaults();
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
        Schema::dropIfExists('web_configs');
    }

    private function seedDefaults(): void
    {
        $configs = [
            // === General ===
            ['key' => 'app_name',           'value' => 'GamerStore',           'type' => 'text',     'group' => 'general', 'label' => 'Nama Website',              'order' => 1],
            ['key' => 'app_tagline',        'value' => 'Marketplace Akun Terpercaya', 'type' => 'text', 'group' => 'general', 'label' => 'Tagline',             'order' => 2],
            ['key' => 'app_description',    'value' => 'Jual beli akun game premium dengan pengiriman otomatis, aman, dan bergaransi.', 'type' => 'textarea', 'group' => 'general', 'label' => 'Deskripsi Website', 'order' => 3],
            ['key' => 'app_logo',           'value' => null,                   'type' => 'image',    'group' => 'general', 'label' => 'Logo Website',              'order' => 4],
            ['key' => 'app_favicon',        'value' => null,                   'type' => 'image',    'group' => 'general', 'label' => 'Favicon',                   'order' => 5],
            ['key' => 'footer_text',        'value' => 'Marketplace Akun Premium Terpercaya', 'type' => 'text', 'group' => 'general', 'label' => 'Footer Text',  'order' => 6],

            // === Colors ===
            ['key' => 'primary_color',      'value' => '#6366f1',              'type' => 'color',    'group' => 'colors', 'label' => 'Warna Primary',             'order' => 1, 'description' => 'Warna utama tombol, link, dan aksen'],
            ['key' => 'secondary_color',    'value' => '#8b5cf6',              'type' => 'color',    'group' => 'colors', 'label' => 'Warna Secondary',           'order' => 2, 'description' => 'Warna gradient kedua'],
            ['key' => 'accent_color',       'value' => '#ec4899',              'type' => 'color',    'group' => 'colors', 'label' => 'Warna Accent',              'order' => 3, 'description' => 'Warna highlight/badge'],
            ['key' => 'bg_color',           'value' => '#0b0e14',              'type' => 'color',    'group' => 'colors', 'label' => 'Background Color',          'order' => 4],
            ['key' => 'card_bg_color',      'value' => 'rgba(255,255,255,0.03)', 'type' => 'text',   'group' => 'colors', 'label' => 'Card Background',           'order' => 5],
            ['key' => 'text_color',         'value' => '#e5e7eb',              'type' => 'color',    'group' => 'colors', 'label' => 'Text Color',                'order' => 6],

            // === Layout ===
            ['key' => 'show_hero_section',     'value' => 'true',  'type' => 'boolean', 'group' => 'layout', 'label' => 'Tampilkan Hero Section',        'order' => 1],
            ['key' => 'show_search_bar',       'value' => 'true',  'type' => 'boolean', 'group' => 'layout', 'label' => 'Tampilkan Search Bar',          'order' => 2],
            ['key' => 'show_category_filter',  'value' => 'true',  'type' => 'boolean', 'group' => 'layout', 'label' => 'Tampilkan Category Filter',     'order' => 3],
            ['key' => 'show_banner_slider',    'value' => 'true',  'type' => 'boolean', 'group' => 'layout', 'label' => 'Tampilkan Banner Slider',       'order' => 4],
            ['key' => 'show_features_section', 'value' => 'true',  'type' => 'boolean', 'group' => 'layout', 'label' => 'Tampilkan Features Section',    'order' => 5, 'description' => 'Section Pengiriman Instant, Bergaransi, Support 24/7'],
            ['key' => 'show_flash_sale',       'value' => 'false', 'type' => 'boolean', 'group' => 'layout', 'label' => 'Tampilkan Flash Sale',          'order' => 6],
            ['key' => 'hero_title',            'value' => "CARI AKUN IMPIANMU\nSEKARANG", 'type' => 'textarea', 'group' => 'layout', 'label' => 'Hero Title',    'order' => 7],
            ['key' => 'hero_subtitle',         'value' => 'Pengiriman otomatis, aman, dan bergaransi. Dapatkan akun game premium dengan harga terbaik.', 'type' => 'textarea', 'group' => 'layout', 'label' => 'Hero Subtitle', 'order' => 8],
            ['key' => 'products_per_page',     'value' => '12',    'type' => 'number',  'group' => 'layout', 'label' => 'Produk Per Halaman',             'order' => 9],

            // === Social ===
            ['key' => 'social_whatsapp',    'value' => '',                     'type' => 'text',    'group' => 'social', 'label' => 'WhatsApp Number',            'order' => 1],
            ['key' => 'social_instagram',   'value' => '',                     'type' => 'text',    'group' => 'social', 'label' => 'Instagram',                  'order' => 2],
            ['key' => 'social_tiktok',      'value' => '',                     'type' => 'text',    'group' => 'social', 'label' => 'TikTok',                     'order' => 3],
            ['key' => 'social_discord',     'value' => '',                     'type' => 'text',    'group' => 'social', 'label' => 'Discord Server',             'order' => 4],
            ['key' => 'social_youtube',     'value' => '',                     'type' => 'text',    'group' => 'social', 'label' => 'YouTube',                    'order' => 5],

            // === SEO ===
            ['key' => 'meta_title',         'value' => 'GamerStore - Marketplace Akun Terpercaya', 'type' => 'text', 'group' => 'seo', 'label' => 'Meta Title',  'order' => 1],
            ['key' => 'meta_description',   'value' => 'Jual beli akun game premium terpercaya', 'type' => 'textarea', 'group' => 'seo', 'label' => 'Meta Description', 'order' => 2],
            ['key' => 'meta_keywords',      'value' => 'jual akun game, marketplace akun, beli akun', 'type' => 'text', 'group' => 'seo', 'label' => 'Meta Keywords', 'order' => 3],
            ['key' => 'google_analytics_id', 'value' => '',                    'type' => 'text',    'group' => 'seo', 'label' => 'Google Analytics ID',           'order' => 4],
        ];

        foreach ($configs as $config) {
            \DB::table('web_configs')->insert(array_merge($config, [
                'description' => $config['description'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
};
