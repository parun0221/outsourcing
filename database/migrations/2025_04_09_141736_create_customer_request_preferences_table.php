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
        Schema::create('customer_request_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_request_id')->constrained()->onDelete('cascade');
            $table->integer('education');          // Maksimal gaji yang diinginkan
            $table->string('preference');
            $table->integer('experience');     // Minimal pengalaman (dalam tahun)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_request_preferences');
    }
};
