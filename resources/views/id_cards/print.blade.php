@php
    use Illuminate\Support\Facades\Storage;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Student ID | {{ $student->full_name }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .id-card {
                box-shadow: none !important;
                border: 2px solid #1e3a8a !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

    <div class="no-print fixed top-4 right-4 flex space-x-3">
        <a href="{{ route('id-cards.view', $student->id) }}"
            class="bg-gray-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-800">
            &larr; Back
        </a>

        <button onclick="window.print()"
            class="bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-800">
            Print ID Card
        </button>
    </div>

    <div class="id-card bg-white rounded-xl shadow-lg overflow-hidden w-full max-w-sm border-4 border-blue-800">

        <div class="bg-blue-800 text-white px-4 py-4 text-center">
            <div class="w-12 h-12 mx-auto bg-white text-blue-800 rounded-full flex items-center justify-center font-bold text-xl">
                S
            </div>

            <h1 class="font-bold mt-2 text-sm leading-tight">
                SHANZU TEACHERS TECHNICAL TRAINING COLLEGE
            </h1>

            <p class="text-[10px] text-blue-200">Official Student Identity Card</p>
        </div>

        <div class="p-4 flex justify-center">
            <div class="w-32 h-40 rounded-lg overflow-hidden border-2 border-blue-700 bg-gray-100 flex items-center justify-center">
                @if($student->photo && Storage::disk('public')->exists($student->photo))
                    <img
                        src="{{ Storage::url($student->photo) }}"
                        alt="{{ $student->full_name }}"
                        class="w-full h-full object-cover"
                    >
                @else
                    <span class="text-gray-500 text-xs">No Photo</span>
                @endif
            </div>
        </div>

        <div class="px-4 pb-4 space-y-2 text-center">
            <h2 class="font-bold text-gray-800">{{ $student->full_name }}</h2>
            <p class="text-sm font-semibold text-blue-800">{{ $student->admission_no }}</p>

            <div class="text-xs text-gray-600">
                <p>{{ $student->department }}</p>
                <p>{{ $student->course }}</p>
            </div>

            <div class="border-t pt-2 text-xs text-gray-600">
                <p><span class="font-semibold">Parent:</span> {{ $student->parent_name }}</p>
                <p><span class="font-semibold">Phone:</span> {{ $student->parent_phone }}</p>
            </div>
        </div>

        <div class="bg-gray-50 border-t px-4 py-3 flex items-center justify-between">
            <div class="text-[10px] text-gray-500">
                <p>Scan to verify</p>
                <p class="font-mono break-all">{{ $student->qr_token }}</p>
            </div>

            <div class="bg-white p-1 border rounded">
                @if($student->qr_token)
                    {!! QrCode::size(80)->generate($student->qr_token) !!}
                @else
                    <div class="w-20 h-20 flex items-center justify-center text-gray-400 text-[10px]">
                        No QR
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-blue-800 text-white text-center py-2">
            <p class="text-[10px]">Valid for academic use only</p>
        </div>

    </div>

</body>
</html>
