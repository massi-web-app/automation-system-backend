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
        Schema::create('product_attribute_values', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_attribute_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('product_batch_id');
            $table->unsignedBigInteger('serial_item_index')->nullable();
            $table->string('value');
            $table->timestamps();

            $table->index('product_id');
            $table->index('product_batch_id');
            $table->index(['product_batch_id', 'serial_item_index'], 'pav_batch_serial_idx');
            $table->index(['product_attribute_id', 'value'], 'pav_attr_value_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_attribute_values');
    }
};
