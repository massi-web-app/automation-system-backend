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
        Schema::table('product_compositions', function (Blueprint $table) {

            $table->unsignedBigInteger('parent_product_batch_id')->index()->after('parent_index_id');

            $table->unsignedBigInteger('child_product_batch_id')->index()->after('child_index_id');

            $table->foreign('parent_product_batch_id')->references('id')->on('product_batches');

            $table->foreign('child_product_batch_id')->references('id')->on('product_batches');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_compositions', function (Blueprint $table) {
            //
        });
    }
};
