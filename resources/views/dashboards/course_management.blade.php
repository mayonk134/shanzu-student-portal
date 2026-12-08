@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Academic Course Management</h1>
            <p class="text-xs text-slate-500">Configure institutional programs, TVET CDACC curricula, and unit structures.</p>
        </div>
        <button class="bg-indigo-600 hover:bg-indigo-500 text-white px-3.5 py-2 rounded-lg text-xs font-semibold shadow flex items-center gap-2 transition">
            <i class="fa-solid fa-plus text-[11px]"></i> Add Curriculum Program
        </button>
    </div>

    <!-- Programs Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($programs as $prog)
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-indigo-300 transition">
            <div class="flex justify-between items-start mb-2">
                <span class="bg-indigo-50 text-indigo-700 font-mono font-bold text-xs px-2.5 py-1 rounded border border-indigo-200">
                    {{ $prog['code'] }}
                </span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $prog['status'] === 'Accredited' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                    {{ $prog['status'] }}
                </span>
            </div>
            <h3 class="font-bold text-sm text-slate-900 mb-1">{{ $prog['title'] }}</h3>
            <p class="text-xs text-slate-500 mb-3"><i class="fa-solid fa-building-columns mr-1 text-slate-400"></i> {{ $prog['department'] }}</p>

            <div class="grid grid-cols-3 gap-2 py-2 border-y border-slate-100 text-center text-xs">
                <div>
                    <span class="text-[10px] text-slate-400 block uppercase">Duration</span>
                    <strong class="text-slate-700">{{ $prog['duration'] }}</strong>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block uppercase">Core Units</span>
                    <strong class="text-slate-700">{{ $prog['units_count'] }} Units</strong>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block uppercase">Capacity</span>
                    <strong class="text-slate-700">{{ $prog['capacity'] }} Seats</strong>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3">
                <button class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1 rounded text-xs font-semibold">Syllabus</button>
                <button class="bg-indigo-600 hover:bg-indigo-500 text-white px-3 py-1 rounded text-xs font-semibold">Manage Units</button>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
