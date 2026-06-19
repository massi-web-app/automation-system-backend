<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Product\Models\Receipt;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number')->unique();
            $table->string('recipient_generation_type', 20)->default(Receipt::RECIPIENT_GENERATE_TYPE);
            $table->enum('recipient_type', [Receipt::RECIPIENT_TYPE_COLLEAGUE, Receipt::RECIPIENT_TYPE_DEPARTMENT])->comment('نوع گیرنده');
            $table->unsignedBigInteger('recipient_id')->comment('آیدی گیرنده یا دپارتمان');
            $table->unsignedBigInteger('issuer_user_id')->comment('کاربر صادر کننده');
            $table->unsignedBigInteger('signer_user_id')->nullable()->comment('کاربر امضا کننده برای هر دپارتمان');
            $table->unsignedBigInteger('requisition_id')->nullable();
            $table->enum('status', [Receipt::STATUS_DRAFT, Receipt::STATUS_PENDING, Receipt::STATUS_SIGNED, Receipt::STATUS_CANCELLED,Receipt::STATUS_REJECT])
                ->default(Receipt::STATUS_DRAFT);
            $table->text('description')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();

            $table->foreign('issuer_user_id')->references('id')->on('users');
            $table->foreign('requisition_id')->references('id')->on('requisitions');
            $table->index(['recipient_type', 'recipient_id']);
            $table->index('status');
            $table->index('requisition_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
