<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Tabel mapping produk lokal ke vendor untuk auto sync
        Schema::create('vendor_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('vendor_name');        // nama vendor (digiflazz, vip-reseller, dll)
            $table->string('vendor_sku');          // SKU produk di vendor
            $table->decimal('vendor_price', 15, 2)->default(0);
            $table->string('vendor_status')->default('active');
            $table->dateTime('last_synced_at')->nullable();
            $table->json('vendor_data')->nullable();
            $table->timestamps();

            $table->unique(['product_id', 'vendor_name']);
        });

        // Log sync history
        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_name');
            $table->integer('total_synced')->default(0);
            $table->integer('total_updated')->default(0);
            $table->integer('total_errors')->default(0);
            $table->enum('status', ['running', 'completed', 'failed'])->default('running');
            $table->text('error_message')->nullable();
            $table->json('details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sync_logs');
        Schema::dropIfExists('vendor_products');
    }
};
