@php
    use Illuminate\Support\Facades\Storage;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student ID Card | {{ $student->full_name }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-800 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-white text-blue-800 rounded-full flex items-center justify-center font-bold">
                    S
                </div>
                <div>
                    <h1 class="font-bold text-lg">Shanzu Teachers Technical Training College</h1>
                    <p class="text-xs text-blue-200">Student ID Card Management</p>
                </div>
            </div>

            <div class="flex items-center space-x-4 text-sm">
                <a href="{{ route('id-cards.index') }}" class="hover:text-blue-200">&larr; Back to ID Cards</a>

                <a href="{{ route('id-cards.print', $student->id) }}"
                    class="bg-green-600 px-4 py-2 rounded-lg font-semibold hover:bg-green-700">
                    Print ID Card
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-10">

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

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">

            <div class="bg-blue-800 text-white px-6 py-5 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold">Official Student Identity Card</h2>
                    <p class="text-blue-200 text-sm">Shanzu Teachers Technical Training College</p>
                </div>

                <div class="text-right">
                    <p class="text-xs text-blue-200">Academic Year</p>
                    <p class="font-bold">2026 / 2027</p>
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="flex flex-col items-center">

                    <div class="w-40 h-48 rounded-lg overflow-hidden border-4 border-blue-700 bg-gray-100 flex items-center justify-center">
                        @if($student->photo && Storage::disk('public')->exists($student->photo))
                            <img
                                src="{{ Storage::url($student->photo) }}"
                                alt="{{ $student->full_name }}"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <span class="text-gray-500 text-sm">No Photo</span>
                        @endif
                    </div>

                    <p class="mt-3 text-center text-sm text-gray-600">Passport Photo</p>

                    <form action="{{ route('id-cards.upload-photo', $student->id) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="mt-4 w-full">

                        @csrf

                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Upload / Replace Passport Photo
                        </label>

                        <input
                            type="file"
                            name="passport_photo"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                            class="w-full text-xs border rounded-lg px-2 py-2"
                            required
                        >

                        <button
                            type="submit"
                            class="mt-2 w-full bg-blue-700 text-white text-xs font-semibold py-2 rounded-lg hover:bg-blue-800"
                        >
                            Save Photo
                        </button>
                    </form>

                </div>

                <div class="md:col-span-2 space-y-3">
                    <div>
                        <p class="text-xs text-gray-500">Full Name</p>
                        <p class="text-lg font-bold text-gray-800">{{ $student->full_name }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">Admission Number</p>
                            <p class="font-semibold text-gray-800">{{ $student->admission_no }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Status</p>
                            <p class="font-semibold text-green-600">{{ $student->status ?? 'Active' }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Department</p>
                            <p class="font-semibold text-gray-800">{{ $student->department }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Course</p>
                            <p class="font-semibold text-gray-800">{{ $student->course }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="font-semibold text-gray-800 break-all">{{ $student->email }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Phone Number</p>
                            <p class="font-semibold text-gray-800">{{ $student->phone_number }}</p>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <p class="text-xs text-gray-500">Parent / Guardian</p>
                        <p class="font-semibold text-gray-800">{{ $student->parent_name }}</p>
                        <p class="text-sm text-gray-600">{{ $student->parent_phone }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 border-t px-6 py-5 flex flex-col md:flex-row items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-gray-500">QR Verification Token</p>
                    <p class="font-mono text-sm text-gray-800 break-all">{{ $student->qr_token }}</p>
                </div>

                <div class="bg-white p-2 border rounded-lg">
                    @if($student->qr_token)
                        {!! QrCode::size(110)->generate($student->qr_token) !!}
                    @else
                        <div class="w-28 h-28 flex items-center justify-center text-gray-400 text-xs">
                            No QR Token
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </main>

</body>
</html>
