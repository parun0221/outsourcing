<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('weekly_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_employee_id')->constrained()->onDelete('cascade');

            $table->date('start_of_week');
            $table->date('end_of_week');

            $table->text('ringkasan_aktivitas');
            $table->text('pencapaian')->nullable();
            $table->text('kendala')->nullable();
            $table->text('rencana_minggu_depan')->nullable();

            $table->string('bukti_file')->nullable();

            $table->boolean('is_verified')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weekly_reports');
    }
};
