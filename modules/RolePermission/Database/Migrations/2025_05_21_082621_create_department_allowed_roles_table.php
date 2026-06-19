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
        Schema::create('department_allowed_roles', function (Blueprint $table) {

            $table->id();

            $table->foreignId('department_id')->index();
            $table->foreignId('role_id')->index();

            $table->timestamps();
            
            $table->unique(['department_id', 'role_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('department_allowed_roles');
    }
};
