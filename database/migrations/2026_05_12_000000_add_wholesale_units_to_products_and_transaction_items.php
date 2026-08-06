<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products') && ! Schema::hasColumn('products', 'unit')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('unit')->default('pcs')->after('name');
            });
        }

        if (Schema::hasTable('transaction_items') && ! Schema::hasColumn('transaction_items', 'product_unit')) {
            Schema::table('transaction_items', function (Blueprint $table) {
                $table->string('product_unit')->default('pcs')->after('product_name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('transaction_items') && Schema::hasColumn('transaction_items', 'product_unit')) {
            Schema::table('transaction_items', function (Blueprint $table) {
                $table->dropColumn('product_unit');
            });
        }

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'unit')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('unit');
            });
        }
    }
};
