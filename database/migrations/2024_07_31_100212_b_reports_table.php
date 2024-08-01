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
        Schema::create('b_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('b_id');
            $table->foreign('b_id')->references('id')->on('beneficiaries')->cascadeOnDelete();
            $table->json('aid_suggested');
            $table->string('report_author');
            $table->json('team');
            $table->string('visit_starting_date');
            $table->string('visit_ending_date');
            $table->string('visit_period');
            $table->string('day');
            $table->date('date');
            $table->integer('final_rate');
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
