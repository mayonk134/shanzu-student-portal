<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - {{ $student->full_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 min-h-screen text-slate-800 font-sans">

    <!-- Top Header -->
    <header class="bg-slate-900 text-white px-6 py-4 flex justify-between items-center shadow">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center font-bold text-xs">ST</div>
            <div>
                <h1 class="font-bold text-xs uppercase tracking-wider">Shanzu College Student Portal</h1>
                <p class="text-[10px] text-indigo-300">Welcome, {{ $student->full_name }}</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('id-cards.view', $student) }}" class="bg-indigo-600 text-white px-3 py-1.5 rounded text-xs font-semibold hover:bg-indigo-500">
                <i class="fa-solid fa-id-card mr-1"></i> My Digital ID
            </a>
            <a href="{{ route('student.login') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded text-xs font-semibold">
                Logout
            </a>
        </div>
    </header>

    <div class="max-w-5xl mx-auto p-6">

        @if(session('success'))
        <div class="mb-5 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600"></i> {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="mb-5 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
            <ul>
                @foreach ($errors->all() as $error)
                    <li><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Student Profile Card -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm mb-6 flex flex-col md:flex-row items-center gap-6">
            <div class="w-20 h-20 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-3xl text-indigo-600">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div class="flex-1 space-y-1 text-center md:text-left">
                <div class="flex items-center gap-2 justify-center md:justify-start">
                    <h2 class="text-lg font-bold uppercase text-slate-900">{{ $student->full_name }}</h2>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $student->status }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 font-mono">Admission No: <strong>{{ $student->admission_no }}</strong></p>
                <p class="text-xs text-slate-600">Program: <strong>{{ $student->course }}</strong></p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left: Download & Upload Assignments -->
            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-900 mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-cloud-arrow-down text-indigo-600"></i> Available Coursework Tasks
                    </h3>

                    <div class="space-y-4">
                        @foreach($activeAssignments as $asgn)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-3">
                            <div class="flex justify-between items-start">
                                <span class="bg-indigo-100 text-indigo-700 font-bold px-2 py-0.5 rounded font-mono">{{ $asgn->unit_code }}</span>
                                <span class="text-slate-400 font-mono">Due: {{ $asgn->due_date }}</span>
                            </div>

                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">{{ $asgn->title }}</h4>
                                <p class="text-slate-600 text-xs mt-1">{{ $asgn->instructions }}</p>
                            </div>

                            <!-- 1. Download Task Button -->
                            <div class="flex items-center gap-2 pt-2 border-t border-slate-200">
                                <a href="{{ route('assignments.download', $asgn->id) }}"
                                   class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 shadow transition">
                                    <i class="fa-solid fa-download"></i> Download Task Brief
                                </a>
                            </div>

                            <!-- 2. Upload Solution File Form -->
                            <form action="{{ route('student.submit') }}" method="POST" enctype="multipart/form-data" class="bg-white p-3 rounded-lg border border-slate-200 space-y-2">
                                @csrf
                                <input type="hidden" name="assignment_id" value="{{ $asgn->id }}">
                                <input type="hidden" name="admission_no" value="{{ $student->admission_no }}">
                                <input type="hidden" name="student_name" value="{{ $student->full_name }}">

                                <label class="block font-bold text-slate-700 text-[11px]">
                                    Upload Your Completed Solution (PDF, ZIP, SQL, DOCX):
                                </label>
                                <div class="flex gap-2 items-center">
                                    <input type="file" name="solution_file" required
                                           class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border rounded cursor-pointer">
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-1.5 rounded-md text-xs shadow transition whitespace-nowrap">
                                        <i class="fa-solid fa-cloud-arrow-up mr-1"></i> Submit
                                    </button>
                                </div>
                            </form>

                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- My Submissions & Scores Table -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-900 mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-clipboard-check text-emerald-600"></i> My Submitted Tasks & Grades
                    </h3>
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 uppercase text-[10px]">
                            <tr>
                                <th class="p-2.5">File Name</th>
                                <th class="p-2.5">Submitted At</th>
                                <th class="p-2.5">Remarks</th>
                                <th class="p-2.5">Grade</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($mySubmissions as $sub)
                            <tr>
                                <td class="p-2.5 font-mono text-indigo-600 flex items-center gap-1">
                                    <i class="fa-solid fa-file"></i> {{ $sub->file_name }}
                                </td>
                                <td class="p-2.5 text-slate-500 font-mono">{{ $sub->created_at->format('M d, h:i A') }}</td>
                                <td class="p-2.5 text-slate-500 text-[11px]">{{ $sub->remarks ?? 'Awaiting evaluation' }}</td>
                                <td class="p-2.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $sub->grade !== 'Pending' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $sub->grade }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-4 text-center text-slate-400">No submissions uploaded yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- Right: Broadcast Announcements -->
            <div class="space-y-6">
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-900 mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-bullhorn text-amber-500"></i> Instructor Announcements
                    </h3>
                    <div class="space-y-3">
                        @foreach($announcements as $ann)
                        <div class="p-3 bg-amber-50/60 border border-amber-200/80 rounded-lg text-xs space-y-1">
                            <span class="font-bold text-slate-800">{{ $ann->title }}</span>
                            <p class="text-slate-600 text-[11px]">{{ $ann->message }}</p>
                            <span class="text-[9px] text-slate-400 font-mono block pt-1">{{ $ann->created_at->diffForHumans() }} &bull; {{ $ann->instructor_name }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
