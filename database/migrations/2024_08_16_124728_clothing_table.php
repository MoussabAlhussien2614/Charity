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
        Schema::create('clothing', function (Blueprint $table) {
            $table->id();
            $table->enum('season', ['Summer','Winter']);
            $table->enum('gender', ['male' , 'female']);
            $table->enum('size' , ['old' , 'kids']);
            $table->double('quantity');
            $table->date('date');
            $table->enum('operation' , ['add' , 'take']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clothing');
    }
};
