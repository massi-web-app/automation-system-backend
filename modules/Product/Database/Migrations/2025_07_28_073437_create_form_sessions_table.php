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
        Schema::create('form_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->string('form_type');
            $table->string('current_step')->nullable();
            $table->text('data')->nullable();
            $table->string('expires_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_sessions');
    }
};
