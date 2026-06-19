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

        Schema::table('receipt_items', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->dropForeign('receipt_items_parent_receipt_item_id_foreign');
            }
        });

        Schema::table('receipt_items', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->dropColumn('parent_receipt_item_id');
            }

            $table->unsignedBigInteger('exit_receipt_id')->nullable()->after('receipt_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('receipt_items', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->dropForeign('receipt_items_exit_receipt_id_foreign');
            }
        });
        Schema::table('receipt_items', function (Blueprint $table) {

            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                $table->dropColumn('exit_receipt_id');
            }

            $table->unsignedBigInteger('parent_receipt_item_id')->nullable()->after('receipt_id');
        });
    }
};
