@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">QR Attendance & Verification</h1>
            <p class="text-xs text-slate-500">Live scanner logs and checkpoint identity access management.</p>
        </div>
        <button class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 rounded-lg text-xs font-semibold shadow flex items-center gap-2 transition">
            <i class="fa-solid fa-camera"></i> Launch Camera Scanner
        </button>
    </div>

    <!-- Real-time Status Card -->
    <div class="bg-gradient-to-r from-slate-900 to-[#1e1b4b] text-white p-6 rounded-2xl shadow-sm mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <span class="bg-emerald-500/20 text-emerald-300 text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-md border border-emerald-500/30">
                Gate Verifier Active
            </span>
            <h3 class="text-lg font-bold mt-2">Checkpoint #1: Shanzu College Main ICT Wing</h3>
            <p class="text-xs text-indigo-200 mt-1">Ready to scan student identification badges and generate timestamped presence logs.</p>
        </div>
        <div class="flex gap-3">
            <div class="bg-white/10 px-4 py-2 rounded-lg text-center backdrop-blur-sm border border-white/10">
                <span class="text-[10px] text-indigo-200 block">Today's Scans</span>
                <span class="text-xl font-bold text-white">142</span>
            </div>
        </div>
    </div>

    <!-- Scan Activity Logs -->
    <h3 class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-3">Live Log Stream</h3>
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-[11px] tracking-wider">
                <tr>
                    <th class="p-3.5">Timestamp</th>
                    <th class="p-3.5">Admission Number</th>
                    <th class="p-3.5">Student Name</th>
                    <th class="p-3.5">Checkpoint</th>
                    <th class="p-3.5">Method</th>
                    <th class="p-3.5">Result</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($recentLogs as $log)
                <tr class="hover:bg-slate-50 transition">
                    <td class="p-3.5 font-mono text-slate-500">{{ $log['time'] }}</td>
                    <td class="p-3.5 font-mono font-semibold text-slate-800">{{ $log['adm_no'] }}</td>
                    <td class="p-3.5 font-bold uppercase text-slate-900">{{ $log['name'] }}</td>
                    <td class="p-3.5 text-slate-600">{{ $log['checkpoint'] }}</td>
                    <td class="p-3.5 text-slate-500 flex items-center gap-1.5">
                        <i class="fa-solid fa-qrcode text-indigo-600"></i> {{ $log['method'] }}
                    </td>
                    <td class="p-3.5">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ str_contains($log['status'], 'Verified') ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            {{ $log['status'] }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
