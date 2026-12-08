<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff & Administration Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4 font-sans text-slate-800">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="bg-[#0f172a] p-6 text-white text-center border-b border-slate-800">
            <div class="w-12 h-12 bg-indigo-600 rounded-xl mx-auto flex items-center justify-center text-xl font-bold mb-2 shadow">
                ST
            </div>
            <h2 class="text-base font-bold uppercase tracking-wider">Faculty & Admin Gateway</h2>
            <p class="text-xs text-slate-400">Institutional Access Workspace</p>
        </div>

        <div class="p-6">
            @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Institutional Email</label>
                    <input type="email" name="email" required value="admin@shanzu.ac.ke" placeholder="admin@shanzu.ac.ke"
                           class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Staff Password</label>
                    <input type="password" name="password" required value="admin123" placeholder="••••••••"
                           class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600">
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-semibold py-2.5 rounded-lg text-xs shadow-md transition">
                    Authenticate Account
                </button>
            </form>

            <div class="mt-4 p-2.5 rounded bg-slate-50 text-[10px] text-slate-500 space-y-1">
                <div><strong>Admin Demo:</strong> admin@shanzu.ac.ke / admin123</div>
                <div><strong>Teacher Demo:</strong> m.chebet@shanzu.ac.ke / teacher123</div>
            </div>
        </div>
    </div>

</body>
</html>
