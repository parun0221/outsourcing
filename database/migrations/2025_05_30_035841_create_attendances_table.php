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
        Schema::create('attendances', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_employee_id')->constrained()->onDelete('cascade');
        $table->date('date');

        $table->time('check_in_time')->nullable();
        $table->time('check_out_time')->nullable();
        $table->string('status')->default('absent');

        // Tambahan dari kamu:
        $table->enum('work_type', ['WFH', 'WFO'])->nullable(); // Ditentukan saat checkout

        // Laporan harian:
        $table->text('aktivitas_harian')->nullable();
        $table->text('kendala')->nullable();
        $table->text('rencana_besok')->nullable();
        $table->string('bukti_kerja')->nullable(); // opsional bukti berupa file/link

        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
