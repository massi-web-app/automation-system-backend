<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_compositions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_product_id');
            $table->foreignId('parent_index_id');
            $table->foreignId('child_product_id');
            $table->foreignId('child_index_id');
            $table->string('date_in');
            $table->string('date_out')->nullable();
            $table->timestamps();

            $table->unique(
                [
                    'parent_product_id',
                    'parent_index_id',
                    'child_product_id',
                    'child_index_id',
                    'date_out'
                ],
                'unique_product_child'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_compositions');
    }
};
