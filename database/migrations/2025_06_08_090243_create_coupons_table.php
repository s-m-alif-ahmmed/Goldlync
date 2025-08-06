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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('code');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->enum('type', ['Fixed', 'Percentage'])->default('Percentage');
            $table->decimal('min_amount', 10, 2)->default(0);
            $table->decimal('max_discount_amount',10,2)->default(0);
            $table->integer('discount');
            $table->integer('max_users')->default(0);
            $table->integer('user_max_use_limit')->default(0);
            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();
            $table->enum('status',['Active', 'Inactive'])->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
