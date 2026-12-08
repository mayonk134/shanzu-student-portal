@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Institutional Reports & Analytics</h1>
            <p class="text-xs text-slate-500">Generate statistical summaries, audits, and performance records.</p>
        </div>
        <button class="bg-slate-900 hover:bg-black text-white px-3.5 py-2 rounded-lg text-xs font-semibold shadow flex items-center gap-2 transition">
            <i class="fa-solid fa-file-pdf text-[11px]"></i> Download Comprehensive Audit
        </button>
    </div>

    <!-- Analytics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs text-slate-500 font-medium">Total Registered</span>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ $reportMetrics['total_students'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs text-slate-500 font-medium">Average Attendance</span>
            <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $reportMetrics['attendance_rate'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs text-slate-500 font-medium">Fee Clearance Rate</span>
            <div class="text-2xl font-bold text-indigo-600 mt-1">{{ $reportMetrics['fee_collection_rate'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs text-slate-500 font-medium">Eligible Candidates</span>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ $reportMetrics['graduating_cohort'] }}</div>
        </div>
    </div>

    <!-- Available Downloadable Reports Grid -->
    <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-3">Institutional Exports</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <i class="fa-solid fa-id-card text-indigo-600 text-xl mb-2"></i>
                <h4 class="font-bold text-slate-900 text-xs">Student ID Registry & QR Audit</h4>
                <p class="text-[11px] text-slate-500 mt-1">Export full list of active badges, tokens, and verified admission numbers.</p>
            </div>
            <button class="mt-4 text-xs font-semibold text-indigo-600 hover:underline text-left">Export CSV &rarr;</button>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <i class="fa-solid fa-coins text-emerald-600 text-xl mb-2"></i>
                <h4 class="font-bold text-slate-900 text-xs">Financial Fee Balances Sheet</h4>
                <p class="text-[11px] text-slate-500 mt-1">Breakdown of fees billed, collected receipts, and outstanding arrears.</p>
            </div>
            <button class="mt-4 text-xs font-semibold text-emerald-600 hover:underline text-left">Export PDF &rarr;</button>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <i class="fa-solid fa-award text-amber-600 text-xl mb-2"></i>
                <h4 class="font-bold text-slate-900 text-xs">Academic Examination Broadsheet</h4>
                <p class="text-[11px] text-slate-500 mt-1">Consolidated marks, CAT assessments, and final computed grades.</p>
            </div>
            <button class="mt-4 text-xs font-semibold text-amber-600 hover:underline text-left">Export Excel &rarr;</button>
        </div>
    </div>
</div>
@endsection
