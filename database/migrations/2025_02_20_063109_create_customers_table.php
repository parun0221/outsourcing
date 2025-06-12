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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('status',['active', 'leads'])->default('leads');
            $table->enum('usedFor', ['private', 'company']);

            // NORMALISASI TO company_info
            $table->string('companyName')->nullable();
            $table->string('companyEmail')->nullable();
            $table->string('companyPhone')->nullable();
            $table->string('companyWebsite')->nullable();
            $table->string('companyDescription')->nullable();
            $table->string('companyAddress1')->nullable();
            $table->string('companyAddress2')->nullable();
            $table->string('companyCity')->nullable();
            $table->string('companyState')->nullable();
            $table->string('companyCountry')->nullable();
            $table->string('companyPostalCode')->nullable();
            $table->timestamps();
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
