<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Password Recovery | Shanzu TTC</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">

        <div class="text-center mb-6">
            <div class="w-16 h-16 mx-auto bg-blue-700 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                S
            </div>
            <h1 class="text-2xl font-bold text-gray-800 mt-3">Shanzu TTC</h1>
            <p class="text-sm text-gray-500">Student Password Recovery Portal</p>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm border border-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800 text-sm border border-red-300">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800 text-sm border border-red-300">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('student.password.reset') }}" method="POST" class="space-y-4">

            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">Admission Number</label>
                <input
                    type="text"
                    name="admission_no"
                    value="{{ old('admission_no') }}"
                    placeholder="e.g. DICT/1001/S24"
                    class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Registered Email or Phone Number</label>
                <input
                    type="text"
                    name="contact"
                    value="{{ old('contact') }}"
                    placeholder="e.g. 0712345678 or brian.koech@student.shanzu.ac.ke"
                    class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">New Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter new password"
                    class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Confirm new password"
                    class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                    required
                >
            </div>

            <button
                type="submit"
                class="w-full bg-blue-700 text-white py-2 rounded-lg font-semibold hover:bg-blue-800 transition"
            >
                Reset Password
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('student.login') }}" class="text-sm text-blue-700 hover:underline">
                &larr; Back to Student Login
            </a>
        </div>

    </div>

</body>
</html>
