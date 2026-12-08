<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Expand students table with personal details, parents info & login credentials
        Schema::table('students', function (Blueprint $table) {
            $table->string('email')->unique()->nullable()->after('full_name');
            $table->string('phone_number')->nullable()->after('email');
            $table->date('date_of_birth')->nullable()->after('phone_number');
            $table->date('admission_date')->nullable()->after('date_of_birth');
            $table->string('parent_name')->nullable()->after('admission_date');
            $table->string('parent_phone')->nullable()->after('parent_name');
            $table->string('password')->default(bcrypt('123456'))->after('parent_phone');
        });

        // 2. Add role column to default users table (for Admin vs Teacher vs Student)
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('admin')->after('email'); // admin, teacher, student
            $table->string('staff_id')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'phone_number',
                'date_of_birth',
                'admission_date',
                'parent_name',
                'parent_phone',
                'password'
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'staff_id']);
        });
    }
};
