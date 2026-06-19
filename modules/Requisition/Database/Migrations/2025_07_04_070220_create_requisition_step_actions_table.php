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
        Schema::create('requisition_step_actions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requisition_action_id');

            $table->boolean('is_active')->default(true);

            $table->foreignId('requisition_step_id');
            $table->foreignId('requisition_template_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisition_step_actions');
    }
};
