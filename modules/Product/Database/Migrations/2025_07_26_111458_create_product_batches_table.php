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
        Schema::create('product_batches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->float('batch_quantity')->default(0);
            $table->float('batch_status_quantity')->default(0);
            $table->foreignId('user_id')->constrained('users');
            $table->string('entry_date');
            $table->timestamps();
            $table->foreign('product_id')->references('id')->on('products');


            $table->index(['product_id']);
            $table->index(['product_id', 'entry_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_batches');
    }
};
