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
        Schema::create('product_units', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('unit_id');
            $table->unsignedBigInteger('product_batch_id');
            $table->boolean('is_base_unit');
            $table->float('conversion_to_base')->nullable();
            $table->timestamps();
            $table->foreign('unit_id')->references('id')->on('units');
            $table->foreign('product_batch_id')->references('id')->on('product_batches');

            $table->index(['product_id']);
            $table->index(['product_batch_id']);
            $table->index(['product_id', 'is_base_unit']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_units');
    }
};
