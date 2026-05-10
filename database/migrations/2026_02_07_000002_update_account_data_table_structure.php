<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('account_data', function (Blueprint $table) {
            // Drop old columns
            if (Schema::hasColumn('account_data', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('account_data', 'password')) {
                $table->dropColumn('password');
            }

            // Add new columns
            $table->string('source_batch_code', 100)->nullable()->after('product_id');
            $table->integer('source_line_number')->nullable()->after('source_batch_code');
            $table->string('delivery_file_name')->nullable()->after('source_line_number');
            $table->enum('delivery_status', ['pending', 'sent', 'failed'])->default('pending')->after('delivery_file_name');
            $table->timestamp('delivered_at')->nullable()->after('delivery_status');
        });
    }

    public function down(): void
    {
        Schema::table('account_data', function (Blueprint $table) {
            // Drop new columns
            if (Schema::hasColumn('account_data', 'source_batch_code')) {
                $table->dropColumn('source_batch_code');
            }
            if (Schema::hasColumn('account_data', 'source_line_number')) {
                $table->dropColumn('source_line_number');
            }
            if (Schema::hasColumn('account_data', 'delivery_file_name')) {
                $table->dropColumn('delivery_file_name');
            }
            if (Schema::hasColumn('account_data', 'delivery_status')) {
                $table->dropColumn('delivery_status');
            }
            if (Schema::hasColumn('account_data', 'delivered_at')) {
                $table->dropColumn('delivered_at');
            }

            // Restore old columns
            $table->string('email')->nullable()->after('product_id');
            $table->text('password')->nullable()->after('email');
        });
    }
};
