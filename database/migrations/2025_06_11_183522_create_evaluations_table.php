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
        Schema::create('evaluations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_employee_id')->constrained()->onDelete('cascade');
        $table->string('period'); // Periode evaluasi, misalnya bulan 1, bulan 2, dst.
        $table->date('start_date'); // Tanggal awal evaluasi (gunakan tanggal awal bulan)
        $table->date('end_date'); // Tanggal akhir evaluasi (gunakan tanggal akhir bulan)
        $table->date('evaluation_date')->nullable(); // Tanggal evaluasi (gunakan tanggal awal bulan)
        $table->integer('score_teknis')->nullable(); // Skor teknis, default null
        $table->integer('score_non_teknis')->nullable(); // Skor non-teknis, default null
        $table->text('note_teknis')->nullable();  // Catatan opsional
        $table->text('note_non_teknis')->nullable(); // Catatan opsional
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
