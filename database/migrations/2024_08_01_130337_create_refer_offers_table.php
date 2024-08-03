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
        Schema::create('refer_offers', function (Blueprint $table) {
            $table->id();
            $table->string('r_first_name');
            $table->string('r_last_name');
            $table->string('r_phone');
            $table->text('r_additional_details')->nullable();
            $table->string('r_email');
            $table->string('relation_with_beneficiary');
            $table->enum('offer_status', ['accepted', 'rejected', 'pending'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refer_offers');
    }
};
