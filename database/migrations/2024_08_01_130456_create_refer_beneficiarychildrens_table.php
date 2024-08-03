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
        Schema::create('refer_beneficiarychildrens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('b_family_id');
            $table->foreign('b_family_id')->references('id')->on('refer_beneficiary_families')->onDelete('cascade');
            $table->string('name');
            $table->date('c_birth_date');
            $table->string('c_birth_place');
            $table->string('educational_status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refer_beneficiarychildrens');
    }
};
