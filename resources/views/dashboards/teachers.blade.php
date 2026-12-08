@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header with Instructor Profile -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2">
                <span class="bg-indigo-100 text-indigo-700 text-[10px] font-bold px-2 py-0.5 rounded border border-indigo-200">
                    FACULTY WORKSPACE
                </span>
                <span class="text-xs text-slate-400 font-mono">{{ $activeTeacher['staff_id'] }}</span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight mt-1">{{ $activeTeacher['name'] }}</h1>
            <p class="text-xs text-slate-500">{{ $activeTeacher['dept'] }} &bull; {{ $activeTeacher['specialization'] }}</p>
        </div>
        <div class="flex gap-2">
            <a href="#new-announcement" class="bg-slate-800 hover:bg-slate-900 text-white px-3.5 py-2 rounded-lg text-xs font-semibold shadow transition flex items-center gap-1.5">
                <i class="fa-solid fa-bullhorn text-[11px]"></i> Broadcast Notice
            </a>
            <a href="#new-assignment" class="bg-indigo-600 hover:bg-indigo-500 text-white px-3.5 py-2 rounded-lg text-xs font-semibold shadow transition flex items-center gap-1.5">
                <i class="fa-solid fa-plus text-[11px]"></i> Post Assignment
            </a>
        </div>
    </div>

    <!-- Feedback Alerts -->
    @if(session('success'))
    <div class="mb-5 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
        <i class="fa-solid fa-circle-check text-emerald-600"></i> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-5 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2">
        <i class="fa-solid fa-circle-exclamation text-rose-600"></i> {{ session('error') }}
    </div>
    @endif

    <!-- Metric Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-500 font-medium">Assigned Units</span>
                <div class="text-2xl font-bold text-slate-900 mt-0.5">{{ count($activeTeacher['active_units']) }} Units</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-sm">
                <i class="fa-solid fa-book"></i>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-500 font-medium">Active Courseworks</span>
                <div class="text-2xl font-bold text-indigo-600 mt-0.5">{{ count($assignments) }} Tasks</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                <i class="fa-solid fa-file-pen"></i>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-500 font-medium">Pending Review Submissions</span>
                <div class="text-2xl font-bold text-amber-600 mt-0.5">{{ $submittedTasks->where('grade', 'Pending')->count() }} Tasks</div>
            </div>
            <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center text-sm">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>
    </div>

    <!-- Section 1: Check Submitted Student Tasks (With Direct Download & Grading) -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm mb-8">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-clipboard-check text-indigo-600"></i> Student Submissions to Review
                </h2>
                <p class="text-[11px] text-slate-500">Click on submitted files to download and inspect solutions, then input grades.</p>
            </div>
            <span class="text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded font-mono font-semibold">
                {{ count($submittedTasks) }} Total
            </span>
        </div>

        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-[10px] tracking-wider">
                <tr>
                    <th class="p-3.5">Admission No</th>
                    <th class="p-3.5">Student Name</th>
                    <th class="p-3.5">Assignment Unit</th>
                    <th class="p-3.5">Submitted File</th>
                    <th class="p-3.5">Submitted At</th>
                    <th class="p-3.5">Grade Status</th>
                    <th class="p-3.5 text-right">Award Grade</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($submittedTasks as $task)
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="p-3.5 font-mono font-semibold text-slate-700">{{ $task->admission_no }}</td>
                    <td class="p-3.5 font-bold uppercase text-slate-900">{{ $task->student_name }}</td>
                    <td class="p-3.5 text-slate-700 font-medium">{{ $task->assignment->title ?? 'General Assignment' }}</td>
                    <td class="p-3.5">
                        @if($task->file_path)
                        <a href="{{ route('teachers.submissions.download', $task->id) }}"
                           class="text-indigo-600 hover:underline flex items-center gap-1 font-mono text-[11px] font-bold">
                            <i class="fa-solid fa-file-arrow-down text-indigo-500"></i> {{ $task->file_name }}
                        </a>
                        @else
                        <span class="text-slate-400 font-mono text-[11px] flex items-center gap-1">
                            <i class="fa-solid fa-file"></i> {{ $task->file_name }}
                        </span>
                        @endif
                    </td>
                    <td class="p-3.5 text-slate-500 font-mono text-[11px]">{{ $task->created_at->format('M d, h:i A') }}</td>
                    <td class="p-3.5">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $task->grade !== 'Pending' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                            {{ $task->grade }}
                        </span>
                    </td>
                    <td class="p-3.5 text-right">
                        @if($task->grade === 'Pending')
                        <form action="{{ route('teachers.submissions.grade', $task->id) }}" method="POST" class="inline-flex gap-1.5 items-center">
                            @csrf
                            <input type="number" name="score" min="0" max="30" placeholder="Score/30" required
                                   class="w-20 px-2 py-1 text-[11px] border border-slate-300 rounded outline-none focus:border-indigo-600">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-2.5 py-1 rounded text-[11px] font-semibold transition">
                                Grade
                            </button>
                        </form>
                        @else
                        <span class="text-xs text-slate-400 font-semibold"><i class="fa-solid fa-check-double text-emerald-500 mr-1"></i> Recorded</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-6 text-center text-slate-400">No student submissions uploaded yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Section 2: Post Assignment & Broadcast Notice Forms -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        <!-- Post New Assignment Form -->
        <div id="new-assignment" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-2 flex items-center gap-2">
                <i class="fa-solid fa-file-circle-plus text-indigo-600"></i> Create & Post Assignment
            </h3>
            <p class="text-xs text-slate-500 mb-4">Post new homework, practical lab task, or project milestone for student cohorts.</p>

            <form action="{{ route('teachers.assignments.store') }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Target Course Unit</label>
                    <select name="unit_code" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs outline-none focus:border-indigo-600">
                        <option value="ICT-601">ICT-601: Advanced DBMS</option>
                        <option value="ICT-609">ICT-609: Web Systems Engineering</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Assignment Title</label>
                    <input type="text" name="title" required placeholder="e.g. Lab Task 4: Triggers and Stored Procedures"
                           class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-600 mb-1">Due Date</label>
                        <input type="date" name="due_date" required value="2026-12-18"
                               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-600 mb-1">Maximum Marks</label>
                        <input type="number" name="max_marks" value="30"
                               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Instructions & Guidelines</label>
                    <textarea name="instructions" rows="3" required placeholder="Specify deliverables, zip/pdf format, and submission rules..."
                              class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-lg shadow transition">
                    Publish Assignment to Students
                </button>
            </form>
        </div>

        <!-- Communicate with Students (Broadcast Announcement) -->
        <div id="new-announcement" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-bullhorn text-indigo-600"></i> Class Announcements & Notices
                </h3>
                <p class="text-xs text-slate-500 mb-4">Send real-time updates directly to student dashboard notifications.</p>

                <form action="{{ route('teachers.announcements.store') }}" method="POST" class="space-y-3 text-xs mb-5">
                    @csrf
                    <div>
                        <label class="block font-semibold text-slate-600 mb-1">Select Cohort / Class</label>
                        <select name="target_audience" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs outline-none focus:border-indigo-600">
                            <option>All Enrolled Students (General)</option>
                            <option>Level 6 ICT Cohort</option>
                            <option>Level 5 Automotive Cohort</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-600 mb-1">Notice Headline</label>
                        <input type="text" name="title" required placeholder="e.g. Schedule change for Thursday afternoon lab"
                               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-600 mb-1">Message Body</label>
                        <textarea name="message" rows="3" required placeholder="Type the message to be displayed on student portal..."
                                  class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-semibold py-2.5 rounded-lg shadow transition">
                        Broadcast Announcement
                    </button>
                </form>
            </div>

            <!-- Recent Broadcasts Feed -->
            <div class="border-t border-slate-100 pt-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block mb-2">Recent Broadcasts</span>
                <div class="space-y-2">
                    @forelse($announcements as $item)
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200/80 text-xs">
                        <div class="flex justify-between items-center mb-1">
                            <span class="font-bold text-slate-800">{{ $item->title }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $item->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-[11px] text-slate-600">{{ $item->message }}</p>
                    </div>
                    @empty
                    <p class="text-xs text-slate-400">No broadcasts published yet.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
