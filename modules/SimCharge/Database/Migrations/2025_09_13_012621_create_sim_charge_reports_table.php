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
        Schema::create('sim_charge_reports', function (Blueprint $table) {

            $table->id();
            $table->foreignId('sim_charge_id');
            $table->foreignId('assignment_id');
            $table->foreignId('reported_by');

            $table->text('description');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sim_charge_reports');
    }
};
