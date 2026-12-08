@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Student ID Card Management</h1>
        <p class="text-xs text-slate-500">Generate, view and print official student identification badges.</p>
    </div>

    <!-- Metric Counters -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-medium text-slate-500">Total Registered Students</span>
                <div class="text-2xl font-bold text-slate-900 mt-0.5">{{ $totalRegistered }}</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-sm">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-medium text-slate-500">ID Cards With QR Tokens</span>
                <div class="text-2xl font-bold text-slate-900 mt-0.5">{{ $totalQrTokens }}</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                <i class="fa-solid fa-qrcode"></i>
            </div>
        </div>
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('id-cards.index') }}" class="mb-4">
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search student name or admission number..."
                   class="w-full bg-white border border-slate-300 rounded-lg pl-9 pr-4 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 shadow-sm transition">
        </div>
    </form>

    <!-- Table Card -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-600 uppercase text-[11px] tracking-wider">
                <tr>
                    <th class="p-3.5 w-10"><input type="checkbox" class="rounded text-indigo-600"></th>
                    <th class="p-3.5">Photo</th>
                    <th class="p-3.5">Admission Number</th>
                    <th class="p-3.5">Student Name</th>
                    <th class="p-3.5">Course</th>
                    <th class="p-3.5">Status</th>
                    <th class="p-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($students as $student)
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="p-3.5"><input type="checkbox" class="rounded text-indigo-600"></td>
                    <td class="p-3.5">
                        <div class="w-8 h-8 rounded-full bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 text-xs">
                            <i class="fa-solid fa-user"></i>
                        </div>
                    </td>
                    <td class="p-3.5 font-mono font-semibold text-slate-700">{{ $student->admission_no }}</td>
                    <td class="p-3.5 font-bold uppercase text-slate-800">{{ $student->full_name }}</td>
                    <td class="p-3.5 uppercase text-slate-600 text-[11px]">{{ $student->course }}</td>
                    <td class="p-3.5">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $student->status === 'Active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            {{ $student->status }}
                        </span>
                    </td>
                    <td class="p-3.5 text-right space-x-1 whitespace-nowrap">
                        <a href="{{ route('id-cards.view', $student) }}" class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 rounded-md text-[11px] font-semibold transition">
                            View ID
                        </a>
                        <a href="{{ route('id-cards.print', $student) }}" class="border border-indigo-600 text-indigo-600 hover:bg-indigo-50 px-3 py-1.5 rounded-md text-[11px] font-semibold transition">
                            Print
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-slate-400">No student records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
