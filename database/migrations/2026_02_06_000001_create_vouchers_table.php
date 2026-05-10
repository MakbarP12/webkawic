<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->enum('type', ['balance', 'discount_fixed', 'discount_percent'])->default('balance');
            $table->decimal('amount', 15, 2);                      // nilai voucher
            $table->decimal('min_purchase', 15, 2)->default(0);     // minimal belanja
            $table->decimal('max_discount', 15, 2)->nullable();     // maks potongan (untuk persen)
            $table->integer('max_usage')->default(1);               // total kali bisa dipakai
            $table->integer('usage_count')->default(0);             // berapa kali sudah dipakai
            $table->integer('per_user_limit')->default(1);          // limit per user
            $table->dateTime('valid_from')->nullable();
            $table->dateTime('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('voucher_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher_usages');
        Schema::dropIfExists('vouchers');
    }
};
