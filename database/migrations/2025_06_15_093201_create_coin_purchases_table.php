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
        Schema::create('coin_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('coin_package_id')->nullable()->constrained('coin_packages')->nullOnDelete();
            $table->string('purchase_id')->nullable();
            $table->enum('type',['Package','Custom'])->default('Custom');
            $table->decimal('amount', 20, 2)->default(0);
            $table->string('coin');
            $table->string('coupon_code')->nullable();
            $table->decimal('coupon_discount_amount', 20, 2)->default(0);
            $table->decimal('total', 20, 2)->default(0);
            $table->string('first_purchase_bonus_coin')->nullable();
            $table->string('stripe_payment_intent_id')->nullable();
            $table->enum('payment_status', ['Pending', 'Unpaid', 'Refunded', 'Failed', 'Paid', 'Rejected'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coin_purchases');
    }
};
