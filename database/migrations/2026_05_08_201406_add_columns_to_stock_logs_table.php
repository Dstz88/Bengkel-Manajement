<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Guard untuk instalasi baru: migration create_stock_logs berjalan setelah file ini.
        if (! Schema::hasTable('stock_logs')) {
            return;
        }

        Schema::table('stock_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('stock_logs', 'product_id')) {
                $table->foreignId('product_id')->after('id')->constrained()->onDelete('cascade');
            }
            if (! Schema::hasColumn('stock_logs', 'product_name')) {
                $table->string('product_name')->after('product_id');
            }
            if (! Schema::hasColumn('stock_logs', 'qty')) {
                $table->integer('qty')->after('product_name');
            }
            if (! Schema::hasColumn('stock_logs', 'type')) {
                $table->string('type')->after('qty');
            }
            if (! Schema::hasColumn('stock_logs', 'description')) {
                $table->string('description')->nullable()->after('type');
            }
            if (! Schema::hasColumn('stock_logs', 'stock_before')) {
                $table->integer('stock_before')->after('description');
            }
            if (! Schema::hasColumn('stock_logs', 'stock_after')) {
                $table->integer('stock_after')->after('stock_before');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('stock_logs')) {
            return;
        }

        Schema::table('stock_logs', function (Blueprint $table) {
            $columns = [
                'product_id',
                'product_name',
                'qty',
                'type',
                'description',
                'stock_before',
                'stock_after',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('stock_logs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
