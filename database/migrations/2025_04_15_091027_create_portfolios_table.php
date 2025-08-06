<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pro_id');
            $table->foreign('pro_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('sub_category_id')->nullable();
            $table->foreign('sub_category_id')->references('id')->on('service_sub_categories')->onDelete('cascade');
            $table->string('name');
            $table->string('slug');
            $table->longText('description')->nullable();
            $table->string('banner')->nullable();
            $table->longText('before_work')->nullable();
            $table->longText('after_work')->nullable();
            $table->string('before_work_image')->nullable();
            $table->string('after_work_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
