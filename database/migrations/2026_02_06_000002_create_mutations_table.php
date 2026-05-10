<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Mutasi pembayaran langsung OVO/GoPay
        Schema::create('payment_mutations', function (Blueprint $table) {
            $table->id();
            $table->string('provider');           // ovo, gopay
            $table->string('mutation_id')->unique();
            $table->decimal('amount', 15, 2);
            $table->string('sender')->nullable();
            $table->string('description')->nullable();
            $table->enum('status', ['pending', 'matched', 'unmatched'])->default('pending');
            $table->foreignId('transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->dateTime('mutation_date');
            $table->json('raw_data')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_mutations');
    }
};
