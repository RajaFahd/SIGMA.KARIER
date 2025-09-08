<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo/logo_s.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class', // aktifkan dark mode berbasis class
      }
    </script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
    <title>SIGMA-Student</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    <div class="flex">
        @include('student.template.sidebar')
        
        <!-- Main Content -->
        <main class="flex-1 pb-6 ml-0 lg:ml-64 min-h-screen">
            @include('student.template.navbar')
            @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                <p>{{ session('success') }}</p>
            </div>
            @endif
            <!-- Application List Section -->
            <div class="max-w-6xl mx-auto px-4 lg:px-6">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 my-6 lg:my-8">
                    <h1 class="text-xl lg:text-2xl font-bold">My Job Applications</h1>
                    <div class="text-sm text-gray-500 dark:text-gray-300">
                        Showing {{ count($applications) }} application(s)
                    </div>
                </div>

                <!-- Desktop Table -->
                <div class="hidden lg:block bg-white dark:bg-gray-700 dark:text-[#FEFCFF] rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <!-- Table Header -->
                    <div class="grid grid-cols-12 bg-gray-50 dark:bg-gray-800 px-6 py-4 text-sm font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                        <div class="col-span-4">Position</div>
                        <div class="col-span-4">Company</div>
                        <div class="col-span-2">Date Applied</div>
                        <div class="col-span-1 text-center">Status</div>
                        <div class="col-span-1 text-center">Aksi</div>
                    </div>

                    <!-- Applications List -->
                    <div class="divide-y divide-gray-200">
                        @foreach ($applications as $app)
                        <div class="grid grid-cols-12 px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors duration-150">
                            <div class="col-span-4 flex items-center" onclick="window.location='{{ route('students.showJobDetail', ['id' => auth()->user()->student->id_student, 'id_job' => $app->id_job]) }}'">
                                <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-briefcase text-blue-600"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-gray-50">{{ $app->job_listing->title }}</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-300">{{ $app->job_listing->job_type }}</div>
                                </div>
                            </div>
                            <div class="col-span-4 flex items-center" onclick="window.location='{{ route('students.showJobDetail', ['id' => auth()->user()->student->id_student, 'id_job' => $app->id_job]) }}'">
                                <div class="flex-shrink-0 h-10 w-10 bg-gray-100 rounded-full flex items-center justify-center mr-4 overflow-hidden">
                                    @if($app->company->img)
                                    <img src="{{ asset('storage/'.$app->company->img) }}" alt="{{ $app->company->name }}" class="h-full w-full object-cover">
                                    @else
                                    <i class="fas fa-building text-gray-400"></i>
                                    @endif
                                </div>
                                <div class="text-gray-900 dark:text-gray-100">{{ $app->company->name }}</div>
                            </div>
                            <div class="col-span-2 text-gray-500 dark:text-gray-300 text-sm flex items-center" onclick="window.location='{{ route('students.showJobDetail', ['id' => auth()->user()->student->id_student, 'id_job' => $app->id_job]) }}'">
                                {{ $app->applied_at->format('M d, Y') }}
                            </div>
                            <div class="col-span-1 flex items-center justify-center" onclick="window.location='{{ route('students.showJobDetail', ['id' => auth()->user()->student->id_student, 'id_job' => $app->id_job]) }}'">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'accepted' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800'
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusClasses[strtolower($app->status)] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($app->status) }}
                                </span>
                            </div>
                            <div class="col-span-1 flex items-center justify-center">
                                <form action="{{ route('students.destroyJob', ['id' => auth()->user()->student->id_student, 'id_job' => $app->id_job]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to cancel this application?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                                
                <!-- Mobile Cards -->
                <div class="lg:hidden space-y-4">
                    @foreach ($applications as $app)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                        <!-- Position & Company -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0 h-8 w-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-briefcase text-blue-600 text-sm"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900 text-sm">{{ $app->job_listing->title }}</div>
                                    <div class="text-xs text-gray-500">{{ $app->company->name }}</div>
                                </div>
                            </div>
                            <!-- Status Badge -->
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'accepted' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800'
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusClasses[strtolower($app->status)] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($app->status) }}
                            </span>
                        </div>
                            
                        <!-- Details -->
                        <div class="grid grid-cols-2 gap-4 text-xs text-gray-600 mb-4">
                            <div>
                                <span class="font-medium">Job Type:</span>
                                <p>{{ $app->job_listing->type_work }}</p>
                                <p>{{ $app->job_listing->type_paid }}</p>
                            </div>
                            <div>
                                <span class="font-medium">Applied:</span>
                                <p>{{ $app->applied_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                            
                        <!-- Actions -->
                        <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                            <button onclick="window.location='{{ route('students.showJobDetail', ['id' => auth()->user()->student->id_student, 'id_job' => $app->id_job]) }}'" 
                                    class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                                View Details
                            </button>
                            <form action="{{ route('students.destroyJob', ['id' => auth()->user()->student->id_student, 'id_job' => $app->id_job]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 text-xs" 
                                        onclick="return confirm('Are you sure you want to cancel this application?')">
                                    <i class="fas fa-trash-alt mr-1"></i>Cancel
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                            
                <!-- Empty State -->
                @if(count($applications) === 0)
                <div class="bg-white dark:bg-gray-700 rounded-xl shadow-sm border border-gray-200 p-6 lg:p-12 text-center">
                    <div class="mx-auto h-16 w-16 lg:h-24 lg:w-24 text-gray-400 dark:text-gray-200 mb-4">
                        <i class="fas fa-file-alt text-3xl lg:text-5xl"></i>
                    </div>
                    <h3 class="text-base lg:text-lg font-medium text-gray-900 dark:text-gray-100 mb-1">No applications yet</h3>
                    <p class="text-gray-500 dark:text-gray-300 mb-4 lg:mb-6 text-sm lg:text-base">You haven't applied to any jobs yet.</p>
                    <a href="{{ route('students.showHome', ['id' => $student->id_student]) }}" 
                       class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Browse Jobs
                    </a>
                </div>
                @endif
            </div>
        </main>
    </div>
    <script>
        const darkToggle = document.querySelector("#dark-toggle");
        const html = document.documentElement;
        // Cek preferensi user di localStorage
        if (localStorage.getItem("theme") === "dark") {
          html.classList.add("dark");
          darkToggle.checked = true; // sinkron toggle
        }
    
        // Event toggle
        darkToggle.addEventListener("change", function () {
          if (this.checked) {
            html.classList.add("dark");
            localStorage.setItem("theme", "dark");
          } else {
            html.classList.remove("dark");
            localStorage.setItem("theme", "light");
          }
        });       
    </script>
</body>
</html>