<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal Login - Shanzu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4 font-sans">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl overflow-hidden">
        <!-- Banner Header -->
        <div class="bg-gradient-to-r from-slate-950 via-indigo-950 to-indigo-900 p-6 text-white text-center">
            <div class="w-12 h-12 bg-indigo-600 rounded-xl mx-auto flex items-center justify-center text-xl font-bold shadow-md mb-2">
                ST
            </div>
            <h2 class="text-base font-bold uppercase tracking-wider">Shanzu Student Portal</h2>
            <p class="text-xs text-indigo-200">Self-Service Student Access Workspace</p>
        </div>

        <!-- Form Body -->
        <div class="p-6">
            @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('student.login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Admission Number</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-id-card text-xs"></i>
                        </span>
                        <input type="text" name="admission_no" value="{{ old('admission_no', 'DICT/1001/S24') }}" required
                               placeholder="e.g. DICT/1001/S24"
                               class="w-full pl-9 pr-3 py-2 text-xs border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-lock text-xs"></i>
                        </span>
                        <input type="password" name="password" required value="student123"
                               placeholder="••••••••"
                               class="w-full pl-9 pr-3 py-2 text-xs border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-500">
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" checked class="rounded text-indigo-600"> Remember me
                    </label>
                    <a href="{{ route('student.password.request') }}" class="text-indigo-600 hover:underline font-semibold">Forgot Password?</a>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-lg text-xs shadow-md transition">
                    Log In to Student Workspace
                </button>
            </form>

            <div class="mt-6 text-center text-[11px] text-slate-400 border-t border-slate-100 pt-3">
                Faculty / Administrator? <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">Staff Login &rarr;</a>
            </div>
        </div>
    </div>

</body>
</html>
