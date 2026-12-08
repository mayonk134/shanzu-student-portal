<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1. Staff / Administrator Login Screen
    public function showStaffLogin()
    {
        return view('auth.staff_login');
    }

    // Authenticate Admin or Teacher
    public function authenticateStaff(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Redirect based on role
            if ($user->role === 'teacher') {
                return redirect()->route('teachers.index')->with('success', 'Logged in to Teacher Workspace.');
            }

            return redirect()->route('dashboard')->with('success', 'Logged in as Administrator.');
        }

        return back()->withErrors(['email' => 'Invalid email or password credentials.'])->onlyInput('email');
    }

    // 2. Student Login Screen
    public function showStudentLogin()
    {
        return view('dashboards.student_login');
    }

    // Authenticate Student via Admission No & Password
    public function authenticateStudent(Request $request)
    {
        $request->validate([
            'admission_no' => 'required|string',
            'password' => 'required|string',
        ]);

        $student = Student::where('admission_no', $request->admission_no)->first();

        if ($student && Hash::check($request->password, $student->password)) {
            Auth::guard('student')->login($student);
            $request->session()->regenerate();

            return redirect()->route('student.dashboard', $student->id)->with('success', "Welcome back, {$student->full_name}!");
        }

        return back()->withErrors(['admission_no' => 'Invalid admission number or password.'])->onlyInput('admission_no');
    }

    // 3. Student Forgot Password Screen
    public function showForgotPassword()
    {
        return view('auth.student_forgot_password');
    }

    // Process Password Reset via Registered Email or Mobile Phone
    public function processForgotPassword(Request $request)
    {
        $request->validate([
            'admission_no' => 'required|string',
            'verification_contact' => 'required|string',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $student = Student::where('admission_no', $request->admission_no)->first();

        if (!$student) {
            return back()->withErrors(['admission_no' => 'No student found with that admission number.']);
        }

        // Match against registered email or phone number
        $contact = trim(strtolower($request->verification_contact));
        $matchesEmail = strtolower($student->email ?? '') === $contact;
        $matchesPhone = trim($student->phone_number ?? '') === trim($request->verification_contact);

        if (!$matchesEmail && !$matchesPhone) {
            return back()->withErrors(['verification_contact' => 'Verification failed: Phone number or email does not match our records for this student.']);
        }

        // Update password
        $student->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()->route('student.login')->with('success', 'Password reset successfully! Log in with your new password.');
    }

    // 4. Logout
    public function logout(Request $request)
    {
        Auth::logout();
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login')->with('success', 'You have been logged out successfully.');
    }
}
