<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('category_product')) {
            Schema::create('category_product', function (Blueprint $table) {
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->foreignId('category_id')->constrained()->cascadeOnDelete();
                $table->primary(['product_id', 'category_id']);
            });
        }

        if (Schema::hasColumn('products', 'category_id')) {
            $products = DB::table('products')
                ->select('id', 'category_id')
                ->whereNotNull('category_id')
                ->get();

            foreach ($products as $product) {
                DB::table('category_product')->updateOrInsert([
                    'product_id' => $product->id,
                    'category_id' => $product->category_id,
                ]);
            }

            Schema::table('products', function (Blueprint $table) {
                $table->dropConstrainedForeignId('category_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('category_product')) {
            Schema::drop('category_product');
        }

        if (! Schema::hasColumn('products', 'category_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            });
        }
    }
};
