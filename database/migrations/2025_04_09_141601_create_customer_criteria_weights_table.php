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
        Schema::create('customer_criteria_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_request_id')->constrained()->onDelete('cascade');
            $table->float('skill_weight');
            $table->float('education_weight');
            $table->float('preference_weight');
            $table->float('experience_weight');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_criteria_weights');
    }
};
