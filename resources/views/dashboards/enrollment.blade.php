<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Enrollment | Shanzu TTC</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Top Navigation -->
    <nav class="bg-blue-800 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-white text-blue-800 rounded-full flex items-center justify-center font-bold">
                    S
                </div>
                <div>
                    <h1 class="font-bold text-lg">Shanzu Teachers Technical Training College</h1>
                    <p class="text-xs text-blue-200">Student Portal Management System</p>
                </div>
            </div>

            <div class="flex items-center space-x-4 text-sm">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-200">Dashboard</a>
                <a href="{{ route('id-cards.index') }}" class="hover:text-blue-200">ID Cards</a>
                <a href="{{ route('enrollment.index') }}" class="font-semibold underline">Enrollment</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="bg-red-600 px-3 py-1 rounded hover:bg-red-700">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Student Enrollment & Admissions</h2>
            <p class="text-gray-600">Register new students, upload passport photos, and record parent/guardian details.</p>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800 border border-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-800 border border-red-300">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Enrollment Form -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">New Student Admission Form</h3>

                <form action="{{ route('enrollment.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Admission Number *</label>
                            <input type="text" name="admission_no" value="{{ old('admission_no') }}"
                                placeholder="e.g. DICT/2001/S26"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Full Name *</label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}"
                                placeholder="e.g. JOHN DOE KAMAU"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email Address *</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                placeholder="e.g. john.doe@student.shanzu.ac.ke"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Phone Number *</label>
                            <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                                placeholder="e.g. 0712345678"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date of Birth *</label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Admission Date *</label>
                            <input type="date" name="admission_date" value="{{ old('admission_date') }}"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Department *</label>
                            <select name="department"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                                required>
                                <option value="">Select Department</option>
                                <option value="ICT & Computing">ICT & Computing</option>
                                <option value="Education">Education</option>
                                <option value="Business Studies">Business Studies</option>
                                <option value="Technical Studies">Technical Studies</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Course / Programme *</label>
                            <input type="text" name="course" value="{{ old('course') }}"
                                placeholder="e.g. Diploma in ICT Technician"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Parent / Guardian Name *</label>
                            <input type="text" name="parent_name" value="{{ old('parent_name') }}"
                                placeholder="e.g. David Kipkoech"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Parent / Guardian Phone *</label>
                            <input type="text" name="parent_phone" value="{{ old('parent_phone') }}"
                                placeholder="e.g. 0722112233"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Student Password</label>
                            <input type="password" name="password"
                                placeholder="Leave blank to use default: 123456"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Student Passport Photo</label>
                            <input type="file" name="photo"
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                class="mt-1 w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200 focus:border-blue-500">
                            <p class="text-xs text-gray-500 mt-1">
                                Upload a clear passport-size photo (JPG, PNG, or WEBP).
                            </p>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-700 text-white py-3 rounded-lg font-semibold hover:bg-blue-800 transition">
                        Submit Enrollment & Create Account
                    </button>
                </form>
            </div>

            <!-- Recent Enrollments -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Recent Enrollments</h3>

                <div class="space-y-3">
                    @forelse($recentEnrollments as $student)
                        <div class="border rounded-lg p-3 flex items-center space-x-3">
                            <div class="w-12 h-12 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center">
                                @if($student->photo && Storage::disk('public')->exists($student->photo))
                                    <img src="{{ Storage::url($student->photo) }}" alt="{{ $student->full_name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-gray-500 text-xs">No Photo</span>
                                @endif
                            </div>

                            <div>
                                <p class="font-semibold text-gray-800">{{ $student->full_name }}</p>
                                <p class="text-xs text-gray-500">{{ $student->admission_no }}</p>
                                <p class="text-xs text-gray-500">{{ $student->course }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">No students enrolled yet.</p>
                    @endforelse
                </div>

                <div class="mt-6 border-t pt-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Total Students</span>
                        <span class="font-bold">{{ $totalCount }}</span>
                    </div>
                    <div class="flex justify-between text-sm mt-2">
                        <span class="text-gray-600">Active Students</span>
                        <span class="font-bold text-green-600">{{ $activeCount }}</span>
                    </div>
                </div>
            </div>

        </div>
    </main>

</body>
</html>
