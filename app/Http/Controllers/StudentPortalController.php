<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StudentPortalController extends Controller
{
    // ==========================================
    // 1. ADMINISTRATOR DASHBOARD
    // ==========================================
    public function dashboard()
    {
        $totalStudents = Student::count();
        $totalActive = Student::where('status', 'Active')->count();
        $totalQrTokens = Student::whereNotNull('qr_token')->count();

        return view('dashboard', compact('totalStudents', 'totalActive', 'totalQrTokens'));
    }

    // ==========================================
    // 2. STUDENT ENROLLMENT
    // ==========================================
    public function enrollmentDashboard()
    {
        $recentEnrollments = Student::latest()->take(10)->get();
        $totalCount = Student::count();
        $activeCount = Student::where('status', 'Active')->count();

        return view('dashboards.enrollment', compact('recentEnrollments', 'totalCount', 'activeCount'));
    }

    public function storeStudentEnrollment(Request $request)
    {
        $request->validate([
            'admission_no'   => 'required|unique:students,admission_no',
            'full_name'      => 'required|string|max:255',
            'email'          => 'required|email|unique:students,email',
            'phone_number'   => 'required|string',
            'date_of_birth'  => 'required|date',
            'admission_date' => 'required|date',
            'parent_name'    => 'required|string',
            'parent_phone'   => 'required|string',
            'department'     => 'required|string',
            'course'         => 'required|string',
            'password'       => 'nullable|min:6',
            'photo'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('student_photos', 'public');
        }

        Student::create([
            'admission_no'   => strtoupper(trim($request->admission_no)),
            'full_name'      => strtoupper(trim($request->full_name)),
            'email'          => strtolower(trim($request->email)),
            'phone_number'   => trim($request->phone_number),
            'date_of_birth'  => $request->date_of_birth,
            'admission_date' => $request->admission_date,
            'parent_name'    => trim($request->parent_name),
            'parent_phone'   => trim($request->parent_phone),
            'department'     => $request->department,
            'course'         => $request->course,
            'status'         => 'Active',
            'photo'          => $photoPath,
            'password'       => Hash::make($request->password ?: '123456'),
        ]);

        return back()->with('success', 'Student profile, photo, credentials, and parent details registered successfully.');
    }

    // Upload or replace passport photo for an existing student
    public function uploadStudentPhoto(Request $request, Student $student)
    {
        $request->validate([
            'passport_photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($student->photo && Storage::disk('public')->exists($student->photo)) {
            Storage::disk('public')->delete($student->photo);
        }

        $photoPath = $request->file('passport_photo')->store('student_photos', 'public');

        $student->update([
            'photo' => $photoPath,
        ]);

        return back()->with('success', 'Passport photo uploaded and updated successfully.');
    }

    public function adminResetStudentPassword(Request $request, Student $student)
    {
        $newPass = $request->input('new_password', '123456');

        $student->update([
            'password' => Hash::make($newPass),
        ]);

        return back()->with('success', "Password for {$student->full_name} has been reset to: {$newPass}");
    }

    // ==========================================
    // 3. STUDENT ID CARDS MANAGEMENT
    // ==========================================
    public function idCardsIndex(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('admission_no', 'like', "%{$search}%")
                  ->orWhere('course', 'like', "%{$search}%");
            });
        }

        $students = $query->latest()->get();
        $totalRegistered = Student::count();
        $totalQrTokens = Student::whereNotNull('qr_token')->count();

        return view('id_cards.index', compact('students', 'totalRegistered', 'totalQrTokens'));
    }

    public function viewId(Student $student)
    {
        return view('id_cards.view', compact('student'));
    }

    public function printId(Student $student)
    {
        return view('id_cards.print', compact('student'));
    }

    // ==========================================
    // 4. TEACHER DASHBOARD & ACTIONS
    // ==========================================
    public function teachersDashboard()
    {
        $activeTeacher = [
            'staff_id' => 'STC/T/0104',
            'name' => 'Dr. Mercy Chebet',
            'dept' => 'ICT & Computing',
            'specialization' => 'Software Systems & Database Dev',
            'email' => 'm.chebet@shanzu.ac.ke',
            'active_units' => [
                'ICT-601: Advanced DBMS',
                'ICT-609: Web Systems Engineering',
            ],
        ];

        $announcements = Announcement::latest()->get();
        $assignments = Assignment::withCount('submissions')->latest()->get();
        $submittedTasks = Submission::with('assignment')->latest()->get();

        return view('dashboards.teachers', compact(
            'activeTeacher',
            'announcements',
            'assignments',
            'submittedTasks'
        ));
    }

    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'target_audience' => 'required|string',
            'message' => 'required|string',
        ]);

        Announcement::create([
            'instructor_name' => 'Dr. Mercy Chebet',
            'target_audience' => $request->target_audience,
            'title' => $request->title,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Announcement broadcasted to students successfully.');
    }

    public function storeAssignment(Request $request)
    {
        $request->validate([
            'unit_code' => 'required|string',
            'title' => 'required|string|max:255',
            'due_date' => 'required|date',
            'max_marks' => 'required|integer',
            'instructions' => 'required|string',
        ]);

        Assignment::create([
            'unit_code' => $request->unit_code,
            'unit_title' => $request->unit_code === 'ICT-601' ? 'Advanced DBMS' : 'Web Engineering',
            'title' => $request->title,
            'instructions' => $request->instructions,
            'due_date' => $request->due_date,
            'max_marks' => $request->max_marks,
            'status' => 'Active',
        ]);

        return back()->with('success', 'New coursework assignment published successfully.');
    }

    public function gradeSubmission(Request $request, Submission $submission)
    {
        $request->validate([
            'score' => 'required|integer|min:0|max:100',
        ]);

        $score = $request->score;
        $max = $submission->assignment->max_marks ?? 30;

        $grade = "{$score}/{$max} ("
            . ($score >= ($max * 0.8) ? 'A' : ($score >= ($max * 0.6) ? 'B' : 'C'))
            . ")";

        $submission->update([
            'score' => $score,
            'grade' => $grade,
            'remarks' => $request->remarks ?? 'Evaluated and recorded.',
        ]);

        return back()->with('success', "Submission for {$submission->student_name} graded successfully.");
    }

    public function downloadSubmission(Submission $submission)
    {
        if ($submission->file_path && Storage::disk('public')->exists($submission->file_path)) {
            return Storage::disk('public')->download($submission->file_path, $submission->file_name);
        }

        $content = "-- SHANZU TTC COURSEWORK SUBMISSION RECORD\n";
        $content .= "STUDENT: {$submission->student_name} ({$submission->admission_no})\n";
        $content .= "FILE: {$submission->file_name}\n";
        $content .= "DATE: " . ($submission->created_at ? $submission->created_at->toDayDateTimeString() : 'Recorded') . "\n";

        $fileName = $submission->file_name ?: ('submission_' . $submission->id . '.sql');

        return response($content, 200, [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    // ==========================================
    // 5. STUDENT DOWNLOADS & TASK SUBMISSION
    // ==========================================
    public function downloadAssignmentBrief(Assignment $assignment)
    {
        if ($assignment->file_path && Storage::disk('public')->exists($assignment->file_path)) {
            return Storage::disk('public')->download($assignment->file_path);
        }

        $content = "=================================================================\n";
        $content .= "   SHANZU TEACHERS TECHNICAL TRAINING COLLEGE\n";
        $content .= "   DEPARTMENT OF ICT & COMPUTING - COURSEWORK TASK SHEET\n";
        $content .= "=================================================================\n\n";
        $content .= "UNIT: {$assignment->unit_code} - {$assignment->unit_title}\n";
        $content .= "TITLE: {$assignment->title}\n";
        $content .= "DEADLINE: {$assignment->due_date} | MARKS: {$assignment->max_marks}\n\n";
        $content .= "INSTRUCTIONS:\n{$assignment->instructions}\n";

        $safeName = Str::slug($assignment->title ?: 'assignment') . "_task_sheet.txt";

        return response($content, 200, [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => "attachment; filename=\"{$safeName}\"",
        ]);
    }

    public function submitStudentTask(Request $request)
    {
        $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'admission_no'  => 'required|string',
            'student_name'  => 'required|string',
            'solution_file' => 'required|file|max:15360|mimes:pdf,zip,doc,docx,sql,txt',
        ]);

        $file = $request->file('solution_file');
        $originalName = $file->getClientOriginalName();
        $storedPath = $file->store('submissions', 'public');

        Submission::create([
            'assignment_id' => $request->assignment_id,
            'admission_no'  => $request->admission_no,
            'student_name'  => $request->student_name,
            'file_name'     => $originalName,
            'file_path'     => $storedPath,
            'score'         => null,
            'grade'         => 'Pending',
        ]);

        return back()->with('success', "File '{$originalName}' uploaded and submitted successfully!");
    }

    // ==========================================
    // 6. STUDENT PORTAL DASHBOARD
    // ==========================================
    public function studentPortalDashboard($id = null)
    {
        $student = $id ? Student::find($id) : Student::first();

        if (!$student) {
            $student = Student::first();
        }

        $activeAssignments = Assignment::where('status', 'Active')->latest()->get();
        $announcements = Announcement::latest()->take(5)->get();
        $mySubmissions = $student
            ? Submission::where('admission_no', $student->admission_no)->latest()->get()
            : collect();

        return view('dashboards.student_dashboard', compact(
            'student',
            'activeAssignments',
            'announcements',
            'mySubmissions'
        ));
    }

    // ==========================================
    // 7. ACADEMIC & FINANCIAL MODULES
    // ==========================================
    public function courseManagementDashboard()
    {
        $programs = [
            [
                'code' => 'DICT-L6',
                'title' => 'Diploma in ICT Technician (Level 6)',
                'department' => 'ICT & Computing',
                'duration' => '3 Years',
                'units_count' => 18,
                'capacity' => 120,
                'status' => 'Accredited',
            ],
            [
                'code' => 'CYBER-L6',
                'title' => 'Diploma in Cybersecurity Operations (Level 6)',
                'department' => 'ICT & Computing',
                'duration' => '2.5 Years',
                'units_count' => 14,
                'capacity' => 60,
                'status' => 'Accredited',
            ],
        ];

        return view('dashboards.course_management', compact('programs'));
    }

    public function coursesDashboard()
    {
        $assignments = [
            [
                'code' => 'ICT-601',
                'title' => 'Advanced Database Management Systems',
                'instructor' => 'Dr. Mercy Chebet',
                'level' => 'Level 6',
                'enrolled' => 42,
                'semester' => 'Term 1 - 2026',
            ],
        ];

        return view('dashboards.courses', compact('assignments'));
    }

    public function examinationsDashboard()
    {
        $exams = [
            [
                'code' => 'ICT-EX-601',
                'title' => 'Database Design & SQL Practical Exam',
                'date' => 'Dec 15, 2026',
                'time' => '09:00 AM - 12:00 PM',
                'venue' => 'ICT Lab 1 & 2',
                'status' => 'Scheduled',
            ],
        ];

        return view('dashboards.examinations', compact('exams'));
    }

    public function marksDashboard()
    {
        $records = [
            [
                'adm_no' => 'DICT/1001/S24',
                'name' => 'BRIAN KIPROTICH KOECH',
                'course' => 'ICT-601 Database Systems',
                'cat_score' => 28,
                'exam_score' => 64,
                'grade' => 'A',
            ],
        ];

        return view('dashboards.marks', compact('records'));
    }

    public function feesDashboard()
    {
        $fees = [
            [
                'adm_no' => 'DICT/1001/S24',
                'name' => 'BRIAN KIPROTICH KOECH',
                'course' => 'ICT Level 6',
                'billed' => 48500,
                'paid' => 48500,
                'balance' => 0,
                'status' => 'Cleared',
            ],
        ];

        return view('dashboards.fees', compact('fees'));
    }

    public function reportsDashboard()
    {
        $reportMetrics = [
            'total_students' => Student::count(),
            'total_active' => Student::where('status', 'Active')->count(),
            'attendance_rate' => '94.2%',
            'fee_collection_rate' => '73.9%',
            'graduating_cohort' => 78,
        ];

        return view('dashboards.reports', compact('reportMetrics'));
    }

    public function attendanceDashboard()
    {
        $recentLogs = [
            [
                'time' => '08:14 AM',
                'adm_no' => 'DICT/1001/S24',
                'name' => 'BRIAN KIPROTICH KOECH',
                'checkpoint' => 'ICT Lab 1 - Entrance',
                'method' => 'QR Scanner',
                'status' => 'Verified',
            ],
        ];

        return view('dashboards.attendance', compact('recentLogs'));
    }
}
