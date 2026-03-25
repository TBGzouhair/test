<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Tambahkan user_id jika belum ada
            if (!Schema::hasColumn('invoices', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            }

            // Tambahkan merchant_id jika belum ada
            if (!Schema::hasColumn('invoices', 'merchant_id')) {
                $table->foreignId('merchant_id')->nullable()->constrained('merchants')->onDelete('cascade');
            }
        });
    }

    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }

            if (Schema::hasColumn('invoices', 'merchant_id')) {
                $table->dropForeign(['merchant_id']);
                $table->dropColumn('merchant_id');
            }
        });
    }
};