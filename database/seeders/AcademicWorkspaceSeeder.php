<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class AcademicWorkspaceSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks to allow truncating
        Schema::disableForeignKeyConstraints();

        Submission::truncate();
        Assignment::truncate();
        Announcement::truncate();

        // Re-enable foreign key checks
        Schema::enableForeignKeyConstraints();

        Announcement::create([
            'instructor_name' => 'Dr. Mercy Chebet',
            'target_audience' => 'Level 6 ICT Cohort',
            'title' => 'CAT 1 Practical Examination Schedule',
            'message' => 'Please install PostgreSQL and pgAdmin 4 prior to Friday morning lab session at 08:30 AM in ICT Lab 2.',
        ]);

        Announcement::create([
            'instructor_name' => 'Dr. Mercy Chebet',
            'target_audience' => 'All Final Year Students',
            'title' => 'Capstone Project Phase 1 Proposals',
            'message' => 'Documentation for the system analysis phase is due next Tuesday midnight on the student portal.',
        ]);

        $asgn1 = Assignment::create([
            'unit_code' => 'ICT-601',
            'unit_title' => 'Advanced Database Management Systems',
            'title' => 'Lab Task 3: Normalization to BCNF & SQL Schemas',
            'instructions' => 'Deconstruct the unnormalized dataset into Boyce-Codd Normal Form and submit script file (.sql).',
            'due_date' => '2026-12-15',
            'max_marks' => 30,
            'status' => 'Active',
        ]);

        $asgn2 = Assignment::create([
            'unit_code' => 'ICT-609',
            'unit_title' => 'Web Systems Engineering',
            'title' => 'Laravel RESTful API with Token Authentication',
            'instructions' => 'Develop a Sanctum-authenticated API CRUD module with validation and postman test results.',
            'due_date' => '2026-12-20',
            'max_marks' => 30,
            'status' => 'Active',
        ]);

        Submission::create([
            'assignment_id' => $asgn1->id,
            'admission_no' => 'DICT/1001/S24',
            'student_name' => 'BRIAN KIPROTICH KOECH',
            'file_name' => 'brian_bcnf_schemas.sql',
            'score' => null,
            'grade' => 'Pending',
        ]);

        Submission::create([
            'assignment_id' => $asgn1->id,
            'admission_no' => 'DICT/1002/S24',
            'student_name' => 'FAITH CHEPKEMOI RUTO',
            'file_name' => 'faith_normalization_doc.pdf',
            'score' => null,
            'grade' => 'Pending',
        ]);

        Submission::create([
            'assignment_id' => $asgn2->id,
            'admission_no' => 'DICT/1004/S24',
            'student_name' => 'MERCY WANJIKU KAMAU',
            'file_name' => 'mercy_laravel_api.zip',
            'score' => null,
            'grade' => 'Pending',
        ]);

        Submission::create([
            'assignment_id' => $asgn1->id,
            'admission_no' => 'DICT/1005/M24',
            'student_name' => 'ESTHER NEKESA WANYONYI',
            'file_name' => 'esther_schemas_v2.sql',
            'score' => 28,
            'grade' => '28/30 (A)',
            'remarks' => 'Clean ER diagram and 3NF mappings.',
        ]);
    }
}
