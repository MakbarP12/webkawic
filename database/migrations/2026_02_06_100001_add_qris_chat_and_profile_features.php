<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add unique_code and qris_proof to transactions
        Schema::table('transactions', function (Blueprint $table) {
            $table->integer('unique_code')->default(0)->after('discount_amount');
            $table->string('qris_proof')->nullable()->after('unique_code');
            $table->timestamp('confirmed_at')->nullable()->after('paid_at');
            $table->string('confirmed_by')->nullable()->after('confirmed_at');
        });

        // Chat messages table (general chat, not just per-transaction)
        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('sender_type', ['user', 'admin'])->default('user');
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('message');
            $table->string('attachment')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // QRIS settings stored in web_configs
        \App\Models\WebConfig::firstOrCreate(
            ['key' => 'payment_mode'],
            ['value' => 'qris_static', 'type' => 'select', 'group' => 'payment', 'label' => 'Mode Pembayaran', 'description' => 'Pilih qris_static untuk QRIS manual, atau tripay untuk payment gateway', 'order' => 1]
        );
        \App\Models\WebConfig::firstOrCreate(
            ['key' => 'qris_enabled'],
            ['value' => '1', 'type' => 'boolean', 'group' => 'payment', 'label' => 'Aktifkan QRIS Statis', 'description' => 'Aktifkan/nonaktifkan pembayaran QRIS statis', 'order' => 2]
        );
        \App\Models\WebConfig::firstOrCreate(
            ['key' => 'qris_image'],
            ['value' => null, 'type' => 'image', 'group' => 'payment', 'label' => 'Gambar QR Code QRIS', 'description' => 'Upload gambar QR code QRIS untuk ditampilkan ke pembeli', 'order' => 3]
        );
        \App\Models\WebConfig::firstOrCreate(
            ['key' => 'qris_name'],
            ['value' => 'QRIS Payment', 'type' => 'text', 'group' => 'payment', 'label' => 'Nama Penerima QRIS', 'description' => 'Nama yang muncul di halaman checkout (contoh: Toko Game Store)', 'order' => 4]
        );
        \App\Models\WebConfig::firstOrCreate(
            ['key' => 'cashify_enabled'],
            ['value' => '0', 'type' => 'boolean', 'group' => 'payment', 'label' => 'Auto-confirm via Cashify', 'description' => 'Otomatis konfirmasi pembayaran melalui webhook Cashify', 'order' => 5]
        );
        \App\Models\WebConfig::firstOrCreate(
            ['key' => 'cashify_webhook_secret'],
            ['value' => '', 'type' => 'text', 'group' => 'payment', 'label' => 'Cashify Webhook Secret', 'description' => 'Secret key untuk verifikasi webhook Cashify', 'order' => 6]
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('chats');

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['unique_code', 'qris_proof', 'confirmed_at', 'confirmed_by']);
        });
    }
};
