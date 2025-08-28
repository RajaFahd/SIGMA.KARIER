<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo/logo_s.png') }}" type="image/png">
    <title>SIGMA-Student</title>
</head>
<body class="bg-gray-50 font-['Poppins']">
    <div class="flex">
        @include('student.template.sidebar')
        
        <!-- Main Content -->
        <main class="flex-1 pb-6 ml-0 lg:ml-64 min-h-screen">
            @include('student.template.navbar')
            <div class="bg-white rounded-2xl shadow-sm p-6 mx-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                        My Mentorships
                    </h2>
                </div>

<div class="overflow-x-auto hidden sm:block">
    <table class="w-full text-sm text-left text-gray-600">
        <thead class="bg-indigo-50 text-gray-700 uppercase text-xs">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Mentor</th>
                <th class="px-4 py-3">Topic</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Start Time</th>
                <th class="px-4 py-3">End Time</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($mentorships as $mentorship)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $mentorship->mentor->first()->full_name ?? '-' }}
                    </td>
                    <td class="px-4 py-3">{{ $mentorship->topic ?? '-' }}</td>
                    <td class="px-4 py-3">
                        {{ $mentorship->date ? \Carbon\Carbon::parse($mentorship->date)->format('d M Y') : '-' }}
                    </td>
                    <td class="px-4 py-3">
                        {{ $mentorship->start_time ? $mentorship->start_time->format('H:i') : '-' }}
                    </td>
                    <td class="px-4 py-3">
                        {{ $mentorship->end_time ? $mentorship->end_time->format('H:i') : '-' }}
                    </td>
                    <td class="px-4 py-3">
                        @if($mentorship->status == 'pending')
                            <span class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs">Pending</span>
                        @elseif($mentorship->status == 'ongoing')
                            <span class="px-2 py-1 rounded-full bg-blue-100 text-blue-800 text-xs">Ongoing</span>
                        @elseif($mentorship->status == 'completed')
                            <span class="px-2 py-1 rounded-full bg-green-100 text-green-800 text-xs">Completed</span>
                        @else
                            <span class="px-2 py-1 rounded-full bg-red-100 text-red-800 text-xs">Canceled</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                        Belum ada mentorship yang terdaftar
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile Card View -->
<div class="sm:hidden space-y-4">
    @forelse($mentorships as $mentorship)
        <div class="border rounded-lg p-4 bg-white shadow-sm">
            <div class="flex justify-between mb-2">
                <h3 class="font-semibold text-gray-800">
                    {{ $mentorship->topic ?? '-' }}
                </h3>
                <span class="text-xs items-start mt-1">
                    @if($mentorship->status == 'pending')
                        <span class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs">Pending</span>
                    @elseif($mentorship->status == 'ongoing')
                        <span class="px-2 py-1 rounded-full bg-blue-100 text-blue-800 text-xs">Ongoing</span>
                    @elseif($mentorship->status == 'completed')
                        <span class="px-2 py-1 rounded-full bg-green-100 text-green-800 text-xs">Completed</span>
                    @else
                        <span class="px-2 py-1 rounded-full bg-red-100 text-red-800 text-xs">Canceled</span>
                    @endif
                </span>
            </div>
            <p class="text-sm text-gray-600"><b>Mentor:</b> {{ $mentorship->mentor->first()->full_name ?? '-' }}</p>
            <p class="text-sm text-gray-600"><b>Date:</b> {{ $mentorship->date ? \Carbon\Carbon::parse($mentorship->date)->format('d M Y') : '-' }}</p>
            <p class="text-sm text-gray-600"><b>Start:</b> {{ $mentorship->start_time ? $mentorship->start_time->format('H:i') : '-' }}</p>
            <p class="text-sm text-gray-600"><b>End:</b> {{ $mentorship->end_time ? $mentorship->end_time->format('H:i') : '-' }}</p>
        </div>
    @empty
        <p class="text-center text-gray-500">Belum ada mentorship yang terdaftar</p>
    @endforelse
</div>

            </div>        
        </main>
    </div>
</body>
</html>