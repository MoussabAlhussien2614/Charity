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
        Schema::create('refer_beneficiary_families', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('beneficiary_id');
            $table->foreign('beneficiary_id')->references('id')->on('refer_beneficiaries')->onDelete('cascade');
            $table->string('partner_name');
            $table->string('partner_father_name');
            $table->string('partner_mother_name');
            $table->date('partner_birth_date');
            $table->string('partner_birth_place');
            $table->integer('family_members_number');
            $table->integer('males_number');
            $table->integer('female_number');
            $table->string('family_provider_name');
            $table->string('family_provider_identity');
            $table->integer('people_count_on_fp');
            $table->integer('under18');
            $table->integer('above18');
            $table->integer('above60');
            $table->boolean('special_needs');
            $table->string('special_needs_situation');
            $table->string('relatives_at_home')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refer_beneficiary_families');
    }
};
