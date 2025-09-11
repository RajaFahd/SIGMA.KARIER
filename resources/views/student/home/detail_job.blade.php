<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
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

    <main class="flex-1 pb-6 ml-0 lg:ml-64">
      <div class="p-6 space-y-6">

        <!-- Alert System -->
        <div x-data="{
            showAlert: false,
            alertMessage: '',
            alertType: '',
            init() {
                // Check for success message
                @if(session('success'))
                    this.showAlert('success', '{{ session('success') }}');
                @endif
                
                // Check for error message
                @if(session('error'))
                    this.showAlert('error', '{{ session('error') }}');
                @endif
            },
            showAlert(type, message) {
                this.alertType = type;
                this.alertMessage = message;
                this.showAlert = true;
                setTimeout(() => {
                    this.showAlert = false;
                }, 3000);
            }
        }">
            <!-- Success Alert -->
            <div x-show="showAlert && alertType === 'success'"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-2"
                 class="fixed top-4 right-4 z-50 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg w-full max-w-xs">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <strong class="font-semibold">Success!</strong>
                        <span x-text="alertMessage" class="block sm:inline"></span>
                    </div>
                    <button @click="showAlert = false" class="ml-4 text-green-500 hover:text-green-700">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Error Alert -->
            <div x-show="showAlert && alertType === 'error'"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-2"
                 class="fixed top-4 right-4 z-50 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-lg w-full max-w-xs">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <strong class="font-semibold">Error!</strong>
                        <span x-text="alertMessage" class="block sm:inline"></span>
                    </div>
                    <button @click="showAlert = false" class="ml-4 text-red-500 hover:text-red-700">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <script>
          function alertSystem() {
            return {
              showSuccess: false,
              showWarning: false,
              initAlerts() {
                // Set success alert if exists in session
                this.showSuccess = {{ session('success') ? 'true' : 'false' }};
                if (this.showSuccess) {
                  setTimeout(() => {
                    this.showSuccess = false;
                  }, 3000);
                }
                
                // Set warning alert if already applied
                this.showWarning = {{ $hasApplied ? 'true' : 'false' }};
                if (this.showWarning) {
                  setTimeout(() => {
                    this.showWarning = false;
                  }, 3000);
                }
              }
            }
          }
        </script>

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-xl lg:text-3xl font-semibold">Job Detail</h1>
                <p class="text-sm text-gray-600 dark:text-gray-300">ID: {{ $job->id_job }}</p>
            </div>
            <a href="{{ route('students.showHome', ['id'=>$student->id_student]) }}" class="text-sm px-4 py-2 bg-gray-200 dark:bg-gray-800 rounded-md hover:bg-gray-300 dark:hover:bg-gray-700 w-full sm:w-auto text-center">
                ← Back
            </a>
        </div>

        {{-- Detail Card --}}
        <div class="bg-white rounded-xl shadow-md p-4 lg:p-6 grid grid-cols-1 gap-6 text-[#081F5C] dark:bg-gray-800 dark:text-[#FEFCFF]">
            <!-- Company Info -->
            <div class="flex items-center gap-3 mb-4">
                @if($job->company->img)
                    <img src="{{ asset('storage/' . ($job->company->img ?? 'default-img.png')) }}" alt="Company Logo" class="h-8 lg:h-10 w-auto">
                @else
                    <div class="h-8 lg:h-10 w-8 lg:w-10 rounded-md bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-building text-gray-500 text-sm lg:text-base"></i>
                    </div>
                @endif
                <h3 class="font-semibold text-lg lg:text-2xl">{{ $job->company->name ?? 'No Company' }}</h3>
            </div>

            <!-- Job Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
                <!-- Left Column - Basic Info -->
                <div class="space-y-3 text-sm lg:text-base">
                    <div>
                        <p class="font-semibold">Title:</p>
                        <p class="text-gray-800 dark:text-gray-200">{{ $job->title }}</p>
                    </div>
                    <div>
                        <p class="font-semibold">Company:</p>
                        <p class="text-gray-800 dark:text-gray-200">{{ $job->company->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="font-semibold">Location:</p>
                        <p class="text-gray-800 dark:text-gray-200">{{ $job->location }}</p>
                    </div>
                    <div>
                        <p class="font-semibold">Work Type:</p>
                        <p class="text-gray-800 dark:text-gray-200">{{ ucfirst($job->type_work) }}</p>
                    </div>
                </div>

                <!-- Right Column - Additional Info -->
                <div class="space-y-3 text-sm lg:text-base">
                    <div>
                        <p class="font-semibold">Paid Type:</p>
                        <p class="text-gray-800 dark:text-gray-200">{{ ucfirst($job->type_paid) }}</p>
                    </div>
                    <div>
                        <p class="font-semibold">Quota:</p>
                        <p class="text-gray-800 dark:text-gray-200">{{ $job->quota ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="font-semibold">Deadline:</p>
                        <p class="text-gray-800 dark:text-gray-200">{{ \Carbon\Carbon::parse($job->deadline)->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="font-semibold">Created At:</p>
                        <p class="text-gray-800 dark:text-gray-200">{{ \Carbon\Carbon::parse($job->created_at)->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Description and Requirements -->
            <div class="space-y-6 text-sm lg:text-base">
                <div>
                    <h2 class="text-lg lg:text-xl font-semibold mb-2">Description</h2>
                    <p class="text-gray-800 dark:text-gray-200 whitespace-pre-line leading-relaxed text-sm lg:text-base">
                        {!! $job->desc !!}
                    </p>
                </div>
                <div>
                    <h2 class="text-lg lg:text-xl font-semibold mb-2">Requirements</h2>
                    <p class="text-gray-800 dark:text-gray-200 whitespace-pre-line leading-relaxed text-sm lg:text-base">
                        {{ $job->requirement }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Apply Button Section --}}
        <div class="mt-6 px-0">
            @if($job->status == 'verified')
                @if($hasApplied)
                    <div class="space-y-3 bg-blue-50 p-4 rounded-lg">
                        <button disabled class="bg-gray-400 text-white px-6 py-3 rounded-lg text-sm font-medium cursor-not-allowed w-full flex items-center justify-center">
                            <i class="fas fa-check-circle mr-2"></i> Sudah Apply
                        </button>
                        <p class="text-sm text-gray-600 text-center">
                            Anda sudah mengajukan lamaran untuk pekerjaan ini pada {{ $applicationDate->format('d M Y H:i') }}
                        </p>
                    </div>
                @else
                    <form action="{{ route('students.applyJob', ['id' => auth()->user()->student->id_student, 'id_job' => $job->id_job]) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-[#081F5C] hover:bg-[#0a2a85] dark:bg-blue-500 dark:hover:bg-blue-700 text-white px-6 py-3 rounded-lg text-sm font-medium flex items-center justify-center w-full">
                            <i class="fas fa-paper-plane mr-2"></i> Apply Sekarang
                        </button>
                    </form>
                @endif
            @else
                @php
                    // ambil link pertama dari desc
                    preg_match('/(https?:\/\/[^\s"<>]+)/', $job->desc, $matches);
                    $applyLink = isset($matches[0]) ? rtrim($matches[0], '"') : '#';
                @endphp
                <a href="{{ $applyLink }}" target="_blank"
                   class="bg-[#081F5C] hover:bg-[#0a2a85] dark:bg-blue-500 dark:hover:bg-blue-700 text-white px-6 py-3 rounded-lg text-sm font-medium flex items-center justify-center w-full text-center">
                    <i class="fas fa-paper-plane mr-2"></i> Apply Sekarang
                </a>
            @endif
        </div>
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