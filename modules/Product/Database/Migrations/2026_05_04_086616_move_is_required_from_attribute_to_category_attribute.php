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
        Schema::table('product_category_attribute', function (Blueprint $table) {
            $table->boolean('is_required')
                ->default(true)
                ->after('product_attribute_id');
        });

        Schema::table('product_attributes', function (Blueprint $table) {
            $table->dropColumn(['is_required']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_attributes', function (Blueprint $table) {
            $table->boolean('is_required')
                ->default(true)
                ->after('input_type_id');
        });

        Schema::table('product_category_attribute', function (Blueprint $table) {
            $table->dropColumn(['is_required']);
        });
    }
};
