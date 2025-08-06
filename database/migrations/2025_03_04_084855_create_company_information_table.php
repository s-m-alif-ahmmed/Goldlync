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
        Schema::create('company_information', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->string('logo')->nullable();
            $table->longText('details')->nullable();
            $table->string('business_duration')->nullable();
            $table->string('team_members')->nullable();
            $table->longText('competitive_advantages')->nullable();
            // $table->string('license_number')->nullable();
            $table->string('work_area')->nullable();
            $table->string('service_radius')->nullable();
            $table->string('location')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('budget_preferences')->nullable();
            $table->string('referral_sources')->nullable();
            $table->enum('warranty', ['Yes' , 'No'])->default('No')->nullable();
            $table->enum('status' , ['Active' , 'Inactive'])->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_information');
    }
};
