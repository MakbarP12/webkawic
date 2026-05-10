<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('transactions', 'confirmed_at')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->timestamp('confirmed_at')->nullable()->after('paid_at');
                $table->string('confirmed_by')->nullable()->after('confirmed_at');
                $table->string('qris_proof')->nullable()->after('notes');
                $table->decimal('discount_amount', 15, 2)->default(0)->after('notes');
                $table->integer('unique_code')->default(0)->after('discount_amount');
                $table->string('voucher_code', 255)->nullable()->after('notes');
            });
        }
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'confirmed_at')) {
                $table->dropColumn('confirmed_at');
            }
            if (Schema::hasColumn('transactions', 'confirmed_by')) {
                $table->dropColumn('confirmed_by');
            }
            if (Schema::hasColumn('transactions', 'qris_proof')) {
                $table->dropColumn('qris_proof');
            }
            if (Schema::hasColumn('transactions', 'discount_amount')) {
                $table->dropColumn('discount_amount');
            }
            if (Schema::hasColumn('transactions', 'unique_code')) {
                $table->dropColumn('unique_code');
            }
            if (Schema::hasColumn('transactions', 'voucher_code')) {
                $table->dropColumn('voucher_code');
            }
        });
    }
};
