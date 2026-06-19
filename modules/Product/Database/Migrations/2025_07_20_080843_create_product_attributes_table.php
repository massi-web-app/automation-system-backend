<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_attributes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->unsignedBigInteger('input_type_id');
            $table->boolean('is_required')->default(true);
            $table->boolean('is_selectable')->default(false);
            $table->boolean('is_unique');
            $table->boolean('is_general');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['is_selectable', 'is_general']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_attributes');
    }
};
