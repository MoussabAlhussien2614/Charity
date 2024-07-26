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
        Schema::create('p2_p_campaigns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('p2p_user_id');
            $table->foreign('p2p_user_id')->references('id')->on('p2_p_users')->cascadeOnDelete();
            $table->string('campaign_name');
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('p2_p_campaigns');
    }
};
