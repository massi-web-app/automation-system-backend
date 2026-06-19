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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->unsignedBigInteger('product_category_id');
            $table->integer('min_stock_alert');
            $table->float('total_quantity')->default(0);
            $table->timestamps();
            $table->foreign('product_category_id')
                ->references('id')
                ->on('product_categories');

            $table->index('product_category_id');
            $table->index(['total_quantity', 'min_stock_alert']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
