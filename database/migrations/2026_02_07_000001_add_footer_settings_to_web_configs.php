<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $configs = [
            // === Footer ===
            ['key' => 'footer_tagline',  'value' => 'Nikmati pengalaman pembelian Voucher dan Topup Game otomatis kapan pun di manapun kamu mau.', 'type' => 'textarea', 'group' => 'footer', 'label' => 'Footer Tagline', 'description' => 'Deskripsi singkat di bawah logo footer', 'order' => 1],
            ['key' => 'footer_phone',    'value' => '0897-1333-368', 'type' => 'text', 'group' => 'footer', 'label' => 'Nomor Telepon', 'description' => 'Ditampilkan di footer bagian kontak', 'order' => 2],
            ['key' => 'footer_email',    'value' => 'support@pebletpay.com', 'type' => 'text', 'group' => 'footer', 'label' => 'Email', 'description' => 'Email kontak footer', 'order' => 3],
            ['key' => 'footer_address',  'value' => 'Jl. Rancamaya, RT.02/RW.02, Bitung Sari, Kec. Ciawi, Kota Bogor, Jawa Barat 16139, Indonesia.', 'type' => 'textarea', 'group' => 'footer', 'label' => 'Alamat', 'description' => 'Alamat ditampilkan di footer', 'order' => 4],
            ['key' => 'app_version',     'value' => '1.0.382', 'type' => 'text', 'group' => 'footer', 'label' => 'Versi Aplikasi', 'description' => 'Ditampilkan di footer', 'order' => 5],
            ['key' => 'footer_col1_title', 'value' => 'Transaksi Tanpa Biaya Admin?', 'type' => 'text', 'group' => 'footer', 'label' => 'Judul Kolom 1', 'description' => 'Judul di atas logo footer', 'order' => 6],
            ['key' => 'show_footer_categories', 'value' => 'true', 'type' => 'boolean', 'group' => 'footer', 'label' => 'Tampilkan Kategori di Footer', 'description' => 'Tampilkan daftar kategori di footer', 'order' => 7],
            ['key' => 'show_footer_info', 'value' => 'true', 'type' => 'boolean', 'group' => 'footer', 'label' => 'Tampilkan Info di Footer', 'description' => 'Tampilkan Ketentuan Layanan, Kebijakan, FAQ', 'order' => 8],
        ];

        foreach ($configs as $config) {
            // Only insert if key doesn't exist yet
            if (!DB::table('web_configs')->where('key', $config['key'])->exists()) {
                DB::table('web_configs')->insert(array_merge($config, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }
    }

    public function down(): void
    {
        DB::table('web_configs')->whereIn('key', [
            'footer_tagline', 'footer_phone', 'footer_email', 'footer_address',
            'app_version', 'footer_col1_title', 'show_footer_categories', 'show_footer_info',
        ])->delete();
    }
};
