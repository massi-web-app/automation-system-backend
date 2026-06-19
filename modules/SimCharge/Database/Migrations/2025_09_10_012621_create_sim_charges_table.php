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
        Schema::create('sim_charges', function (Blueprint $table) {

            $table->id();

            $table->string('code')->unique();
            $table->integer('amount');

            $table->foreignId('operator_id');

            $table->string('usage_status');
            $table->string('health_status');

            $table->foreignId('created_by');
            $table->bigInteger('user_serial');

            $table->text('description')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sim_charges');
    }
};
