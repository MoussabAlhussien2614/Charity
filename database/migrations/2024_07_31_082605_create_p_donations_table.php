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
        Schema::create('p_donations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('p_d_categories')->cascadeOnDelete();
            $table->string('item');
            $table->text('item_description');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('address')->nullable();
            $table->date('date')->nullable();
            $table->string('phone_num');
            $table->enum('status', ['wait' , 'accept' , 'refuse'])->default('wait');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('p_donations');
    }
};
