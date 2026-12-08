<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHANZU STUDENT PORTAL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex min-h-screen text-slate-800 font-sans">

    <!-- Midnight-Navy Sidebar -->
    <aside class="w-64 bg-[#0f172a] text-slate-300 flex flex-col justify-between hidden md:flex shrink-0 border-r border-slate-800">
        <div>
            <!-- Header Brand -->
            <div class="p-4 bg-[#020617] border-b border-slate-800 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-black text-sm shadow">
                    ST
                </div>
                <div>
                    <h1 class="text-white font-bold text-xs tracking-wider uppercase">SHANZU PORTAL</h1>
                    <p class="text-[10px] text-indigo-400 font-medium">ICT MANAGEMENT SYSTEM</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="p-3 text-xs space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white font-semibold shadow' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-gauge w-4"></i> Dashboard
                </a>

                <div class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Academics & Enrollment</div>
                <a href="{{ route('enrollment.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('enrollment.*') ? 'bg-indigo-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-user-plus w-4"></i> Student Enrollment
                </a>
                <a href="{{ route('id-cards.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('id-cards.*') ? 'bg-indigo-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-address-card w-4"></i> Student ID Cards
                </a>
                <a href="{{ route('courses.manage') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('courses.manage') ? 'bg-indigo-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-layer-group w-4"></i> Course Management
                </a>
                <a href="{{ route('courses.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('courses.index') ? 'bg-indigo-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-book-bookmark w-4"></i> Unit Assignments
                </a>
                <a href="{{ route('teachers.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('teachers.*') ? 'bg-indigo-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-user-tie w-4"></i> Teachers Directory
                </a>

                <div class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Exams & Finance</div>
                <a href="{{ route('examinations.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('examinations.*') ? 'bg-indigo-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-file-lines w-4"></i> Examinations
                </a>
                <a href="{{ route('marks.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('marks.*') ? 'bg-indigo-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-award w-4"></i> Marks & Results
                </a>
                <a href="{{ route('fees.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('fees.*') ? 'bg-indigo-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-receipt w-4"></i> Fees & Balances
                </a>

                <div class="px-3 pt-3 pb-1 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Reports & Portals</div>
                <a href="{{ route('reports.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('reports.*') ? 'bg-indigo-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-chart-pie w-4"></i> System Reports
                </a>
                <a href="{{ route('attendance.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('attendance.*') ? 'bg-indigo-600 text-white font-semibold' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-qrcode w-4"></i> QR Attendance
                </a>
                <a href="{{ route('student.login') }}" target="_blank" class="flex items-center gap-2.5 px-3 py-2 rounded-lg hover:bg-slate-800 text-indigo-400 hover:text-indigo-300 transition">
                    <i class="fa-solid fa-arrow-up-right-from-square w-4"></i> Student Login Portal
                </a>
            </nav>
        </div>

        <div class="p-3 text-[10px] text-slate-500 border-t border-slate-800 text-center">
            Shanzu Student Portal &copy; 2026 | Version 2.0
        </div>
    </aside>

    <!-- Main Content Body -->
    <main class="flex-1 p-6 md:p-8 overflow-y-auto">
        @yield('content')
    </main>

</body>
</html>
