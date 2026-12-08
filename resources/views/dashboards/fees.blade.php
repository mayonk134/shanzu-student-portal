@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Fees & Financial Management</h1>
            <p class="text-xs text-slate-500">Track student term billing, payments, fee clearance, and outstanding balances.</p>
        </div>
        <button class="bg-indigo-600 hover:bg-indigo-500 text-white px-3.5 py-2 rounded-lg text-xs font-semibold shadow flex items-center gap-2 transition">
            <i class="fa-solid fa-plus text-[11px]"></i> Record Payment Receipt
        </button>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500">Total Billed This Term</span>
            <div class="text-2xl font-bold text-slate-900 mt-1">KES 232,500</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500">Total Collected</span>
            <div class="text-2xl font-bold text-emerald-600 mt-1">KES 172,000</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-medium text-slate-500">Outstanding Balances</span>
            <div class="text-2xl font-bold text-rose-600 mt-1">KES 60,500</div>
        </div>
    </div>

    <!-- Fees Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-[11px] tracking-wider">
                <tr>
                    <th class="p-3.5">Admission Number</th>
                    <th class="p-3.5">Student Name</th>
                    <th class="p-3.5">Course</th>
                    <th class="p-3.5 text-right">Billed (KES)</th>
                    <th class="p-3.5 text-right">Paid (KES)</th>
                    <th class="p-3.5 text-right">Balance (KES)</th>
                    <th class="p-3.5 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($fees as $f)
                <tr class="hover:bg-slate-50 transition">
                    <td class="p-3.5 font-mono font-semibold text-slate-700">{{ $f['adm_no'] }}</td>
                    <td class="p-3.5 font-bold uppercase text-slate-900">{{ $f['name'] }}</td>
                    <td class="p-3.5 text-slate-600">{{ $f['course'] }}</td>
                    <td class="p-3.5 text-right font-mono">{{ number_format($f['billed']) }}</td>
                    <td class="p-3.5 text-right font-mono text-emerald-600 font-semibold">{{ number_format($f['paid']) }}</td>
                    <td class="p-3.5 text-right font-mono font-bold {{ $f['balance'] > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                        {{ number_format($f['balance']) }}
                    </td>
                    <td class="p-3.5 text-center">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $f['status'] === 'Cleared' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($f['status'] === 'Partial' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                            {{ $f['status'] }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
