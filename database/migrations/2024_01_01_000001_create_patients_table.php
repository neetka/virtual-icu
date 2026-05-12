<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('icu_room');
            $table->text('condition')->nullable();
            $table->string('status')->default('admitted'); // admitted, discharged, critical
            $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('family_member_id')->nullable()->constrained('users')->onDelete('set null');
            $table->date('admission_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
