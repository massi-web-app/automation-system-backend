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
        Schema::create('receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receipt_id')->constrained()->onDelete('cascade');
            $table->foreignId('parent_receipt_item_id')->nullable()->constrained('receipt_items');
            $table->foreignId('product_id')->constrained();
            $table->foreignId('product_batch_id')->constrained('product_batches');
            $table->unsignedBigInteger('serial_item_index')->nullable();
            $table->integer('quantity')->default(1);
            $table->text('notes')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();
            $table->unique(['receipt_id', 'product_id', 'serial_item_index']);
            $table->index(['product_id', 'product_batch_id']);
            $table->index(['parent_receipt_item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipt_items');
    }
};
