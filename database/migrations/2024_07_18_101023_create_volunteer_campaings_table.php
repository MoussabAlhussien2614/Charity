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
        Schema::create('volunteer_campaings', function (Blueprint $table) {
            $table->id();
            $table->string('photo');
            $table->string('name');
            $table->date('start_date');
            $table->integer('volunteer_needed');
            $table->integer('volunteer_number')->nullable();
            $table->text('caption');
            $table->boolean('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_campaings');
    }
};
