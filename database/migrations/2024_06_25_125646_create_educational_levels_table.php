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
        Schema::create('educational_levels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('v_id');
            $table->foreign('v_id')->references('id')->on('volunteers')->cascadeOnDelete();
            $table->enum('level_name', ['شهادة ابتدائية', 'شهادة ثانوية', 'شهادة جامعية', 'دراسات عليا']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('educational_levels');
    }
};
