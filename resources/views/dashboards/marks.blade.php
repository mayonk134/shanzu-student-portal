@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Marks & Performance Management</h1>
            <p class="text-xs text-slate-500">Record coursework (CAT) marks, compute end-of-term results, and view student grades.</p>
        </div>
        <div class="flex gap-2">
            <button class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-2 rounded-lg text-xs font-semibold shadow flex items-center gap-2 transition">
                <i class="fa-solid fa-download text-[11px]"></i> Export BroadSheets
            </button>
        </div>
    </div>

    <!-- Marks Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-[11px] tracking-wider">
                <tr>
                    <th class="p-3.5">Admission Number</th>
                    <th class="p-3.5">Student Name</th>
                    <th class="p-3.5">Course Unit</th>
                    <th class="p-3.5 text-center">CAT (30%)</th>
                    <th class="p-3.5 text-center">Exam (70%)</th>
                    <th class="p-3.5 text-center">Total (100%)</th>
                    <th class="p-3.5 text-center">Grade</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($records as $rec)
                @php $total = $rec['cat_score'] + $rec['exam_score']; @endphp
                <tr class="hover:bg-slate-50 transition">
                    <td class="p-3.5 font-mono font-semibold text-slate-700">{{ $rec['adm_no'] }}</td>
                    <td class="p-3.5 font-bold uppercase text-slate-800">{{ $rec['name'] }}</td>
                    <td class="p-3.5 text-slate-600">{{ $rec['course'] }}</td>
                    <td class="p-3.5 text-center font-mono">{{ $rec['cat_score'] }}</td>
                    <td class="p-3.5 text-center font-mono">{{ $rec['exam_score'] }}</td>
                    <td class="p-3.5 text-center font-bold font-mono {{ $total >= 70 ? 'text-emerald-600' : ($total >= 50 ? 'text-indigo-600' : 'text-amber-600') }}">
                        {{ $total }}%
                    </td>
                    <td class="p-3.5 text-center">
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-800">
                            {{ $rec['grade'] }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
