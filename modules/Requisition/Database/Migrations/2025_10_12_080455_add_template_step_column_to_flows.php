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
        Schema::table('requisition_flows', function (Blueprint $table) {
            $table->foreignId('template_step_id')->nullable()->after('requisition_id');

            $table->dropColumn('requisition_step_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requisition_flows', function (Blueprint $table) {
            $table->dropColumn('template_step_id');
            $table->foreignId('requisition_step_id')->nullable()->after('requisition_id');
        });
    }
};
