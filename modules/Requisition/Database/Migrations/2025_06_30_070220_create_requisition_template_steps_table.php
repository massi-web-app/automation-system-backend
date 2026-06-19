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
        Schema::create('requisition_template_steps', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requisition_template_id');

            $table->foreignId('requisition_step_id');

            $table->tinyInteger('step_order')->unsigned();

            $table->boolean('skip_self_approval')->default(true);
            $table->boolean('is_active')->default(true);
            
            $table->boolean('signature_required')->default(false);
            $table->boolean('receipt_required')->default(false);
            $table->boolean('quote_form_required')->default(false);


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisition_template_steps');
    }
};
