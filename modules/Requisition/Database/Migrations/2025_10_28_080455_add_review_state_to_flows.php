<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Requisition\Enums\ReviewStateEnum;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('requisition_flows', function (Blueprint $table) {
            $table->string('review_state')
                ->default('waiting')
                ->after('decider_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requisition_flows', function (Blueprint $table) {
            $table->dropColumn('review_state');
        });
    }
};
