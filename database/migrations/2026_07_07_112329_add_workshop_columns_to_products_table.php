<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku')->unique()->nullable()->after('id');
            $table->string('barcode')->unique()->nullable()->after('sku');
            $table->foreignId('supplier_id')->nullable()->constrained()->onDelete('set null')->after('category_id');
            $table->string('brand')->nullable()->after('unit');
            $table->text('description')->nullable()->after('brand');
            $table->integer('min_stock')->default(0)->after('stock');
            $table->string('status')->default('active')->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropColumn([
                'sku',
                'barcode',
                'supplier_id',
                'brand',
                'description',
                'min_stock',
                'status',
            ]);
        });
    }
};