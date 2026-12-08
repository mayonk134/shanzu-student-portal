<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Announcements Table
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('instructor_name')->default('Dr. Mercy Chebet');
            $table->string('target_audience'); // e.g. All Students, ICT Level 6
            $table->string('title');
            $table->text('message');
            $table->timestamps();
        });

        // 2. Assignments Table
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('unit_code'); // e.g. ICT-601
            $table->string('unit_title');
            $table->string('title');
            $table->text('instructions');
            $table->date('due_date');
            $table->integer('max_marks')->default(30);
            $table->enum('status', ['Active', 'Closed'])->default('Active');
            $table->timestamps();
        });

        // 3. Submissions Table
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $table->string('admission_no');
            $table->string('student_name');
            $table->string('file_name');
            $table->integer('score')->nullable();
            $table->string('grade')->default('Pending');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('announcements');
    }
};
