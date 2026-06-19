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
        Schema::create('sim_charge_requisitions', function (Blueprint $table) {

            $table->id();
            $table->foreignId('requested_by');

            $table->bigInteger('requested_amount');
            $table->bigInteger('assigned_amount');

            $table->foreignId('operator_id');

            $table->string('target_kind');
            $table->string('target_type')->nullable();
            $table->string('target_id')->nullable();

            $table->text('user_note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sim_charge_requisitions');
    }
};
