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
        Schema::create('food', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['رز','برغل','سكر','شاي','زيت','حبوب','حليب','معلبات','سيريلاك','other']);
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
        //
    }
};
