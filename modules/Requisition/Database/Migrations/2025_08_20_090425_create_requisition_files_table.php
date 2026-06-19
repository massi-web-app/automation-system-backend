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
        Schema::create('requisition_files', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requisition_id');
            $table->foreignId('requisition_flow_id')->nullable();
            $table->foreignId('uploaded_by');

            $table->string('path');
            $table->string('original_name');
            $table->string('extension');
            $table->string('size');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisition_files');
    }
};
