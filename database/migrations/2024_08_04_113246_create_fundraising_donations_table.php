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
        Schema::create('fundraising_donations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fundraising_id');
            $table->foreign('fundraising_id')->references('id')->on('fundraisings')->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone_num');
            $table->date('pay_date');
            $table->enum('pay_method', ['electronic_payment' , 'cash_by_anybody']);
            $table->double('amount');
            $table->enum('Electronic_payment', ['Syriatel_Cash' , 'MTN_Cash'])->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->foreign('region_id')->references('id')->on('addresses')->onDelete('cascade');
            $table->string('street')->nullable();
            $table->string('details')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fundraising_donations');
    }
};
