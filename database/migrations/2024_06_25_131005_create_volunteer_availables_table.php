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
        Schema::create('volunteer_availables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('v_id');
            $table->unsignedBigInteger('day_id');
            $table->unsignedBigInteger('time_id');
            $table->foreign('v_id')->references('id')->on('volunteers')->cascadeOnDelete();
            $table->foreign('day_id')->references('id')->on('days')->cascadeOnDelete();
            $table->foreign('time_id')->references('id')->on('times')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_availables');
    }
};
