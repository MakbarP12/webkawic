<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('account_data', function (Blueprint $table) {
            // Kembalikan kolom email dan password yang terhapus
            if (!Schema::hasColumn('account_data', 'email')) {
                $table->string('email')->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('account_data', 'password')) {
                $table->text('password')->nullable()->after('email');
            }
            // Pastikan delivery_status sudah ada (dari migration sebelumnya)
            if (!Schema::hasColumn('account_data', 'delivery_status')) {
                $table->enum('delivery_status', ['pending', 'sent', 'failed'])
                      ->default('pending')
                      ->after('additional_info');
            }
        });
    }

    public function down(): void
    {
        Schema::table('account_data', function (Blueprint $table) {
            if (Schema::hasColumn('account_data', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('account_data', 'password')) {
                $table->dropColumn('password');
            }
        });
    }
};