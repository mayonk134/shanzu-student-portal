@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Course Assignments</h1>
            <p class="text-xs text-slate-500">Allocate academic teaching modules and track student enrollment per cohort.</p>
        </div>
        <button class="bg-indigo-600 hover:bg-indigo-500 text-white px-3.5 py-2 rounded-lg text-xs font-semibold shadow flex items-center gap-2 transition">
            <i class="fa-solid fa-plus text-[11px]"></i> Assign New Unit
        </button>
    </div>

    <!-- Course Modules Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($assignments as $course)
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-indigo-300 transition">
            <div class="flex justify-between items-start mb-2">
                <span class="bg-indigo-50 text-indigo-700 font-mono font-bold text-xs px-2.5 py-1 rounded border border-indigo-200">
                    {{ $course['code'] }}
                </span>
                <span class="text-[11px] bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-full font-medium">
                    {{ $course['level'] }}
                </span>
            </div>
            <h3 class="font-bold text-sm text-slate-900 mb-1">{{ $course['title'] }}</h3>
            <p class="text-xs text-slate-500 mb-4">Lead Instructor: <strong class="text-slate-700">{{ $course['instructor'] }}</strong></p>

            <div class="flex items-center justify-between text-xs pt-3 border-t border-slate-100 text-slate-500">
                <span><i class="fa-solid fa-users text-indigo-500 mr-1"></i> <strong>{{ $course['enrolled'] }}</strong> Enrolled</span>
                <span class="font-medium text-slate-600">{{ $course['semester'] }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
