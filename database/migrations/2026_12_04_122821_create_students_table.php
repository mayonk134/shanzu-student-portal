<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('admission_no')->unique();
            $table->string('full_name');
            $table->string('department')->default('ICT');
            $table->string('course')->default('ICT TECHNICIAN LEVEL 6');
            $table->string('photo_path')->nullable();
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->string('qr_token')->unique()->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
