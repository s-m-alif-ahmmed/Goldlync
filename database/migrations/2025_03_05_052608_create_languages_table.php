<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_information_id')
                  ->constrained('company_information')
                  ->onDelete('cascade');            $table->string('name');
            $table->enum('status', ['Active', 'Deactive'])->default('Active');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('languages');
    }
};
