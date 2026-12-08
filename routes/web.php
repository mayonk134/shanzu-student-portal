<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\AuthController;

// ====================================================================
// 1. ROOT & DEFAULT REDIRECTION
// ====================================================================
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ====================================================================
// 2. AUTHENTICATION & ACCESS CONTROL
// ====================================================================

// Staff / Administration Login
Route::get('/login', [AuthController::class, 'showStaffLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticateStaff'])->name('login.post');

// Student Self-Service Login
Route::get('/student-login', [AuthController::class, 'showStudentLogin'])->name('student.login');
Route::post('/student-login', [AuthController::class, 'authenticateStudent'])->name('student.login.post');

// Student Password Recovery
Route::get('/student/forgot-password', [AuthController::class, 'showForgotPassword'])->name('student.password.request');
Route::post('/student/forgot-password', [AuthController::class, 'processForgotPassword'])->name('student.password.reset');

// Universal Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);

// ====================================================================
// 3. ADMINISTRATOR & MAIN INSTITUTIONAL DASHBOARD
// ====================================================================
Route::get('/dashboard', [StudentPortalController::class, 'dashboard'])->name('dashboard');

// Student ID Cards Management
Route::prefix('student-id-cards')->name('id-cards.')->group(function () {
    Route::get('/', [StudentPortalController::class, 'idCardsIndex'])->name('index');
    Route::get('/{student}/view', [StudentPortalController::class, 'viewId'])->name('view');
    Route::get('/{student}/print', [StudentPortalController::class, 'printId'])->name('print');

    // Upload or replace passport photo for existing students
    Route::post('/{student}/upload-photo', [StudentPortalController::class, 'uploadStudentPhoto'])->name('upload-photo');
});

// Admin Direct Student Password Reset
Route::post('/admin/students/{student}/reset-password', [StudentPortalController::class, 'adminResetStudentPassword'])->name('admin.student.reset_pwd');

// ====================================================================
// 4. TEACHER WORKSPACE & INTERACTIVE ACTIONS
// ====================================================================
Route::prefix('teachers')->name('teachers.')->group(function () {
    Route::get('/', [StudentPortalController::class, 'teachersDashboard'])->name('index');
    Route::post('/announcements', [StudentPortalController::class, 'storeAnnouncement'])->name('announcements.store');
    Route::post('/assignments', [StudentPortalController::class, 'storeAssignment'])->name('assignments.store');
    Route::post('/submissions/{submission}/grade', [StudentPortalController::class, 'gradeSubmission'])->name('submissions.grade');
    Route::get('/download-submission/{submission}', [StudentPortalController::class, 'downloadSubmission'])->name('submissions.download');
});

// ====================================================================
// 5. STUDENT SELF-SERVICE PORTAL & ASSIGNMENT FILE TRANSFERS
// ====================================================================
Route::get('/student-dashboard/{id?}', [StudentPortalController::class, 'studentPortalDashboard'])->name('student.dashboard');
Route::get('/assignments/{assignment}/download', [StudentPortalController::class, 'downloadAssignmentBrief'])->name('assignments.download');
Route::post('/student-dashboard/upload-submission', [StudentPortalController::class, 'submitStudentTask'])->name('student.submit');

// ====================================================================
// 6. ACADEMICS, FINANCE, EXAMINATIONS & REPORTS
// ====================================================================

// Student Enrollment & Admissions
Route::get('/enrollment', [StudentPortalController::class, 'enrollmentDashboard'])->name('enrollment.index');
Route::post('/enrollment', [StudentPortalController::class, 'storeStudentEnrollment'])->name('enrollment.store');

// Curriculum & Unit Assignments
Route::get('/course-management', [StudentPortalController::class, 'courseManagementDashboard'])->name('courses.manage');
Route::get('/courses', [StudentPortalController::class, 'coursesDashboard'])->name('courses.index');

// Examinations & Student Performance Marks
Route::get('/examinations', [StudentPortalController::class, 'examinationsDashboard'])->name('examinations.index');
Route::get('/marks', [StudentPortalController::class, 'marksDashboard'])->name('marks.index');

// Financial Accounting & Fee Balances
Route::get('/fees', [StudentPortalController::class, 'feesDashboard'])->name('fees.index');

// Institutional Audits & Reports
Route::get('/reports', [StudentPortalController::class, 'reportsDashboard'])->name('reports.index');

// Attendance Logging & QR Gate Verification
Route::get('/attendance', [StudentPortalController::class, 'attendanceDashboard'])->name('attendance.index');
