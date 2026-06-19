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
        Schema::create('requisition_flows', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requisition_id');

            $table->foreignId('requisition_step_id');
            $table->foreignId('requisition_action_id')->nullable();
            $table->foreignId('flow_back')->nullable();

            $table->string('decider_type');
            $table->foreignId('decider_id');

            $table->longText('note')->nullable();

            $table->boolean('is_signed')->default(false);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisition_flows');
    }
};
