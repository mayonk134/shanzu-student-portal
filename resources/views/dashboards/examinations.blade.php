@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Examinations Management</h1>
            <p class="text-xs text-slate-500">Schedule assessments, assign invigilators, and allocate examination halls.</p>
        </div>
        <button class="bg-indigo-600 hover:bg-indigo-500 text-white px-3.5 py-2 rounded-lg text-xs font-semibold shadow flex items-center gap-2 transition">
            <i class="fa-solid fa-calendar-plus text-[11px]"></i> New Exam Timetable
        </button>
    </div>

    <!-- Exam Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($exams as $exam)
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-indigo-300 transition">
            <div class="flex justify-between items-start mb-2">
                <span class="bg-slate-100 text-slate-700 font-mono font-bold text-xs px-2.5 py-1 rounded">
                    {{ $exam['code'] }}
                </span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $exam['status'] === 'Scheduled' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                    {{ $exam['status'] }}
                </span>
            </div>
            <h3 class="font-bold text-sm text-slate-900 mb-2">{{ $exam['title'] }}</h3>

            <div class="space-y-1 text-xs text-slate-500 mb-4">
                <div><i class="fa-regular fa-calendar text-indigo-500 mr-1.5"></i> Date: <strong class="text-slate-700">{{ $exam['date'] }}</strong></div>
                <div><i class="fa-regular fa-clock text-indigo-500 mr-1.5"></i> Time: <strong class="text-slate-700">{{ $exam['time'] }}</strong></div>
                <div><i class="fa-solid fa-location-dot text-indigo-500 mr-1.5"></i> Room: <strong class="text-slate-700">{{ $exam['venue'] }}</strong></div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1 rounded text-xs font-semibold">Attendance Sheet</button>
                <button class="bg-indigo-600 hover:bg-indigo-500 text-white px-3 py-1 rounded text-xs font-semibold">View Details</button>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
