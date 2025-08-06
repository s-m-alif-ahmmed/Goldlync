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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('questionnaires_id')->constrained('questionnaires')->onDelete('cascade');
            $table->string('order_number')->unique();
            $table->unsignedBigInteger('first_pro')->nullable();
            $table->unsignedBigInteger('second_pro')->nullable();
            $table->unsignedBigInteger('third_pro')->nullable();
            $table->unsignedBigInteger('confirm_pro')->nullable();
            $table->string('budget')->nullable();
            $table->string('amount')->nullable();
            $table->enum('type', ['Dollar', 'Percentage'])->default('Dollar');
            $table->enum('reviewed_at', ['not_reviewed', 'request_sent', 'reviewed'])->default('not_reviewed');
            $table->enum('payment_status', ['Refunded', 'Paid', 'Unpaid'])->default('Unpaid');
            $table->enum('status', ['Pending', 'Completed', 'Cancel'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
