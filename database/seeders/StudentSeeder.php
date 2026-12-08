<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Student::truncate();
        User::truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Create System Admin
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@shanzu.ac.ke',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // 2. Create Faculty Teachers
        User::create([
            'name' => 'Dr. Mercy Chebet',
            'email' => 'm.chebet@shanzu.ac.ke',
            'password' => Hash::make('teacher123'),
            'role' => 'teacher',
            'staff_id' => 'STC/T/0104',
        ]);

        User::create([
            'name' => 'Eng. Patrick Mwachofi',
            'email' => 'p.mwachofi@shanzu.ac.ke',
            'password' => Hash::make('teacher123'),
            'role' => 'teacher',
            'staff_id' => 'STC/T/0101',
        ]);

        // 3. Create Students with full profile info
        $students = [
            [
                'admission_no'   => 'DICT/1001/S24',
                'full_name'      => 'BRIAN KIPROTICH KOECH',
                'email'          => 'brian.koech@student.shanzu.ac.ke',
                'phone_number'   => '0712345678',
                'date_of_birth'  => '2004-05-14',
                'admission_date' => '2024-09-01',
                'parent_name'    => 'David Kipkoech',
                'parent_phone'   => '0722112233',
                'department'     => 'ICT',
                'course'         => 'ICT TECHNICIAN LEVEL 6',
                'status'         => 'Active',
                'password'       => Hash::make('student123'),
            ],
            [
                'admission_no'   => 'DICT/1002/S24',
                'full_name'      => 'FAITH CHEPKEMOI RUTO',
                'email'          => 'faith.ruto@student.shanzu.ac.ke',
                'phone_number'   => '0723456789',
                'date_of_birth'  => '2005-02-22',
                'admission_date' => '2024-09-01',
                'parent_name'    => 'Sarah Chepkoech',
                'parent_phone'   => '0733445566',
                'department'     => 'ICT',
                'course'         => 'ICT TECHNICIAN LEVEL 6',
                'status'         => 'Active',
                'password'       => Hash::make('student123'),
            ],
            [
                'admission_no'   => 'DICT/1004/S24',
                'full_name'      => 'MERCY WANJIKU KAMAU',
                'email'          => 'mercy.kamau@student.shanzu.ac.ke',
                'phone_number'   => '0734567890',
                'date_of_birth'  => '2003-11-10',
                'admission_date' => '2024-09-01',
                'parent_name'    => 'James Kamau',
                'parent_phone'   => '0711998877',
                'department'     => 'ICT',
                'course'         => 'SOFTWARE ENGINEERING LEVEL 6',
                'status'         => 'Active',
                'password'       => Hash::make('student123'),
            ],
        ];

        foreach ($students as $data) {
            Student::create($data);
        }
    }
}
