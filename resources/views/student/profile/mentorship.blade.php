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
    <title>SIGMA-Student</title>
</head>
<body class="bg-gray-50 font-['Poppins']">
    <div class="flex">
        @include('student.template.sidebar')
        
        <!-- Main Content -->
        <main class="flex-1 p-6 ml-64 min-h-screen">
            @include('student.template.navbar')
            
            <!-- Mentorship List Section -->
            <div class="max-w-6xl mx-auto my-8">
                <!-- Header -->
                <div class="flex justify-between items-center mb-8">
                    <h1 class="text-2xl font-bold text-gray-800">My Mentorship Programs</h1>
                    <div class="text-sm text-gray-500">
                        {{ count($mentorships) }} active mentorship(s)
                    </div>
                </div>

                <!-- Mentorship Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($mentorships as $m)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 hover:shadow-lg transition-shadow duration-300">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <div class="flex-shrink-0 h-12 w-12 bg-indigo-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-user-tie text-indigo-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $m->mentor->user->name }}</h3>
                                    <p class="text-sm text-gray-500">Mentor</p>
                                </div>
                            </div>
                            
                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt text-gray-400 mr-2 w-5"></i>
                                    <span class="text-sm text-gray-600">Started: {{ $m->created_at->format('M d, Y') }}</span>
                                </div>
                                
                                <div class="flex items-center">
                                    <i class="fas fa-clock text-gray-400 mr-2 w-5"></i>
                                    <span class="text-sm text-gray-600">Duration: {{ $m->duration }} weeks</span>
                                </div>
                                
                                <div class="flex items-center">
                                    <i class="fas fa-tag text-gray-400 mr-2 w-5"></i>
                                    <span class="text-sm text-gray-600">Field: {{ $m->field }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'active' => 'bg-green-100 text-green-800',
                                    'completed' => 'bg-blue-100 text-blue-800',
                                    'rejected' => 'bg-red-100 text-red-800'
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusClasses[strtolower($m->status)] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($m->status) }}
                            </span>
                            
                            <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                View Details <i class="fas fa-chevron-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Empty State -->
                @if(count($mentorships) === 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                    <div class="mx-auto h-24 w-24 text-gray-400 mb-4">
                        <i class="fas fa-user-tie text-5xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">No mentorship programs yet</h3>
                    <p class="text-gray-500 mb-6">You haven't joined any mentorship programs yet.</p>
                    <a href="{{ route('students.showMentorship', ['id' => $student->id_student]) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Browse Mentors
                    </a>
                </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>