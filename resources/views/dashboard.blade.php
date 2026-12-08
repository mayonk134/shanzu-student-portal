@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Institutional Dashboard</h1>
            <p class="text-xs text-slate-500">Welcome to your central administration workspace.</p>
        </div>
        <div class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1.5 rounded-full font-semibold flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> System Online
        </div>
    </div>

    <!-- Gradient Welcome Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-indigo-900 text-white p-7 rounded-2xl shadow-md mb-8 border border-slate-800">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="bg-indigo-500/20 text-indigo-300 text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-md border border-indigo-500/30">System Administrator</span>
                <h2 class="text-2xl font-bold mt-2">Welcome Back, Administrator!</h2>
                <p class="text-xs text-indigo-200 mt-1 max-w-xl">
                    You are connected to the <span class="text-white font-medium">Shanzu Student Management Portal</span>. Access student records, generate QR-enabled ID badges, and track examinations.
                </p>
            </div>
            <a href="{{ route('id-cards.index') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2.5 rounded-lg text-xs font-semibold shadow transition whitespace-nowrap">
                Manage ID Cards &rarr;
            </a>
        </div>
    </div>

    <!-- Metrics Counters -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-500 font-medium">Total Registered Students</span>
                <div class="text-2xl font-bold text-slate-900 mt-0.5">{{ $totalStudents }}</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-sm">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-500 font-medium">Active Students</span>
                <div class="text-2xl font-bold text-emerald-600 mt-0.5">{{ $totalActive }}</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                <i class="fa-solid fa-user-check"></i>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-500 font-medium">Active QR Tokens</span>
                <div class="text-2xl font-bold text-indigo-600 mt-0.5">{{ $totalQrTokens }}</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                <i class="fa-solid fa-qrcode"></i>
            </div>
        </div>
    </div>

    <!-- Management Modules Grid -->
    <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-4">Management Modules</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-indigo-300 hover:shadow transition flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-lg mb-3">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <h4 class="font-bold text-slate-900 text-sm">Student Enrollment</h4>
                <p class="text-xs text-slate-500 mt-1">Enroll learners, modify records, and track departmental cohorts.</p>
            </div>
            <a href="{{ route('enrollment.index') }}" class="mt-4 text-xs font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1">
                Open Enrollment <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-indigo-300 hover:shadow transition flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg mb-3">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <h4 class="font-bold text-slate-900 text-sm">Student ID Cards</h4>
                <p class="text-xs text-slate-500 mt-1">Generate verification QR codes and print standard college ID credentials.</p>
            </div>
            <a href="{{ route('id-cards.index') }}" class="mt-4 text-xs font-semibold text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
                Open ID Cards <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-indigo-300 hover:shadow transition flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-lg mb-3">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <h4 class="font-bold text-slate-900 text-sm">QR Code Attendance</h4>
                <p class="text-xs text-slate-500 mt-1">Real-time attendance logging and class gate-access verification.</p>
            </div>
            <a href="{{ route('attendance.index') }}" class="mt-4 text-xs font-semibold text-purple-600 hover:text-purple-800 flex items-center gap-1">
                Launch Scanner <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

    </div>
</div>
@endsection
