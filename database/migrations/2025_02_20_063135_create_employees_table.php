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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->nullable()->default(null)->constrained()->onDelete('cascade');
            $table->string('jobposition')->nullable();
            $table->string('serial_number')->nullable();

            $table->enum('status',['freelancer', 'contract', 'fresh']);
            $table->date('startDate')->nullable();
            $table->date('endDate')->nullable();
            

            // NORMALISASI TO employeeinfo

            
            
            $table->string('phone')->nullable();
            $table->date('birthDate')->nullable();
            $table->string('gender')->nullable();
            $table->string('maritalStatus')->nullable();
            

            
            // NORMALISASI TO employeecontactinfo
            
            
            $table->string('fax')->nullable();

            
            // NORMALISASI TO employeeaddressinfo
            $table->string('address1')->nullable();
            $table->string('address2')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('postalCode')->nullable();

            // NORMALISASI TO employeeskills
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
