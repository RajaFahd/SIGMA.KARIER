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
        <main class="flex-1 pb-6 ml-0 lg:ml-64 min-h-screen" x-data="{ showSuccess: false, showError: false, message: '' }">
            @include('student.template.navbar')
            <!-- Success/Error Alerts -->
            <div x-show="showSuccess" x-transition class="fixed top-4 right-4 z-50 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg w-full max-w-xs">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <strong class="font-semibold">Success!</strong>
                        <span x-text="message" class="block sm:inline"></span>
                    </div>
                    <button @click="showSuccess = false" class="ml-4 text-green-500 hover:text-green-700">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div x-show="showError" x-transition class="fixed top-4 right-4 z-50 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-lg w-full max-w-xs">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <strong class="font-semibold">Error!</strong>
                        <span x-text="message" class="block sm:inline"></span>
                    </div>
                    <button @click="showError = false" class="ml-4 text-red-500 hover:text-red-700">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Connection List Section -->
            <div class="max-w-6xl mx-auto px-4 lg:px-6">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 my-6 lg:my-8">
                    <h1 class="text-xl lg:text-2xl font-bold">My Company Connections</h1>
                    <div class="text-sm text-gray-500 dark:text-gray-300">
                        Showing {{ count($connections) }} connection(s)
                    </div>
                </div>
                <div class="mb-4">
                    <!-- Search Form -->
                    <form method="GET" id="search-form" class="w-full lg:w-auto text-center">
                        <div class="flex gap-2 lg:gap-4">
                            <input 
                                type="text" 
                                name="search" 
                                value="{{ request('search') }}" 
                                placeholder="Search company..." 
                                class="flex h-10 lg:h-12 border-2 border-[#081F5C] dark:border-[#FEFCFF] bg-transparent rounded-full px-4 py-2 text-sm lg:text-base" 
                                id="search-input"
                            />
                            <button type="submit" class="text-[#081F5C] dark:text-[#FEFCFF] text-lg lg:text-2xl my-auto">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>                    
                        </div>
                    </form>                    
                </div>
                <!-- Desktop Table -->
                <div class="hidden lg:block bg-white dark:bg-gray-700 dark:text-[#FEFCFF] rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <!-- Table Header -->
                    <div class="grid grid-cols-12 bg-gray-50 dark:bg-gray-800 px-6 py-4 text-sm font-medium text-gray-500 dark:text-[#FEFCFF] uppercase tracking-wider">
                        <div class="col-span-6">Company</div>
                        <div class="col-span-4">Status</div>
                        <div class="col-span-2 text-right">Action</div>
                    </div>

                    <!-- Connections List -->
                    <div class="divide-y divide-gray-200">
                        @foreach ($connections as $connection)
                        <div class="grid grid-cols-12 px-6 py-4 transition-colors duration-150">
                            <div class="col-span-6 flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-gray-100 rounded-full flex items-center justify-center mr-4 overflow-hidden">
                                    @if($connection->company->img)
                                    <img src="{{ asset('storage/'.$connection->company->img) }}" alt="{{ $connection->company->name }}" class="h-full w-full object-cover">
                                    @else
                                    <i class="fas fa-building text-gray-400"></i>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-gray-100">{{ $connection->company->name }}</div>
                                    <div class="text-sm text-gray-500 dark:text-gray-300">{{ $connection->company->industry }}</div>
                                    <a href="{{ route('students.showDetailCompany', ['id' => $student->id_student, 'id_company' => $connection->company->id_company]) }}" class="text-blue-600 dark:text-blue-300 text-xs">Detail-></a>
                                </div>
                            </div>
                            <div class="col-span-4 flex items-center">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'connected' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800'
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusClasses[strtolower($connection->status)] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($connection->status) }}
                                </span>
                            </div>
                            <div class="col-span-2 flex items-center justify-end space-x-2">
                                @if($connection->status == 'pending' 
                                    && $connection->id_student == $student->id_student
                                    && $connection->requested_by === 'company')
                                    <form method="POST" action="{{ route('students.acceptConnection', ['id' => $student->id_student, 'connection' => $connection->id_connection]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-green-600 hover:text-green-900">
                                            <i class="fas fa-check"></i> Accept
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" 
                                      x-data="{
                                          deleteConnection() {
                                              if (confirm('Are you sure you want to remove this connection?')) {
                                                  fetch('{{ route('students.destroyConnection', [
                                                      'id' => auth()->user()->student->id_student,
                                                      'connection' => $connection->id_connection
                                                  ]) }}', {
                                                      method: 'DELETE',
                                                      headers: {
                                                          'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                          'Accept': 'application/json',
                                                          'Content-Type': 'application/json'
                                                      }
                                                  })
                                                  .then(response => response.json())
                                                  .then(data => {
                                                      if (data.success) {
                                                          message = data.message;
                                                          showSuccess = true;
                                                          setTimeout(() => { showSuccess = false; location.reload(); }, 1500);
                                                      } else {
                                                          message = data.message || 'Failed to remove connection.';
                                                          showError = true;
                                                          setTimeout(() => { showError = false; }, 3000);
                                                      }
                                                  })
                                                  .catch(() => {
                                                      message = 'An error occurred while removing the connection.';
                                                      showError = true;
                                                      setTimeout(() => { showError = false; }, 3000);
                                                  });
                                              }
                                          }
                                      }"
                                      @submit.prevent="deleteConnection"
                                      class="inline">
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash-alt"></i> Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Mobile Cards -->
                <div class="lg:hidden space-y-4">
                    @foreach ($connections as $connection)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 p-4">
                        <!-- Company Info -->
                        <div class="flex items-center gap-3 mb-4">
                            <div class="flex-shrink-0 h-10 w-10 bg-gray-100 rounded-full flex items-center justify-center overflow-hidden">
                                @if($connection->company->img)
                                <img src="{{ asset('storage/'.$connection->company->img) }}" alt="{{ $connection->company->name }}" class="h-full w-full object-cover">
                                @else
                                <i class="fas fa-building text-gray-400"></i>
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="font-medium text-gray-900 dark:text-gray-100 text-sm">{{ $connection->company->name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-300">{{ $connection->company->industry }}</div>
                            </div>
                        </div>
                        <a href="{{ route('students.showDetailCompany', ['id' => $student->id_student, 'id_company' => $connection->company->id_company]) }}" class="text-blue-600 dark:text-blue-300 text-xs">Detail-></a>
                        <!-- Status & Actions -->
                        <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                            <!-- Status -->
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'connected' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800'
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusClasses[strtolower($connection->status)] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($connection->status) }}
                            </span>
                            
                            <!-- Actions -->
                            <div class="flex items-center gap-3">
                                @if($connection->status == 'pending' 
                                    && $connection->id_student == $student->id_student
                                    && $connection->requested_by === 'company')
                                    <form method="POST" action="{{ route('students.acceptConnection', ['id' => $student->id_student, 'connection' => $connection->id_connection]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-green-600 hover:text-green-900 text-xs font-medium">
                                            <i class="fas fa-check mr-1"></i>Accept
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" 
                                      x-data="{
                                          deleteConnection() {
                                              if (confirm('Are you sure you want to remove this connection?')) {
                                                  fetch('{{ route('students.destroyConnection', [
                                                      'id' => auth()->user()->student->id_student,
                                                      'connection' => $connection->id_connection
                                                  ]) }}', {
                                                      method: 'DELETE',
                                                      headers: {
                                                          'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                          'Accept': 'application/json',
                                                          'Content-Type': 'application/json'
                                                      }
                                                  })
                                                  .then(response => response.json())
                                                  .then(data => {
                                                      if (data.success) {
                                                          message = data.message;
                                                          showSuccess = true;
                                                          setTimeout(() => { showSuccess = false; location.reload(); }, 1500);
                                                      } else {
                                                          message = data.message || 'Failed to remove connection.';
                                                          showError = true;
                                                          setTimeout(() => { showError = false; }, 3000);
                                                      }
                                                  })
                                                  .catch(() => {
                                                      message = 'An error occurred while removing the connection.';
                                                      showError = true;
                                                      setTimeout(() => { showError = false; }, 3000);
                                                  });
                                              }
                                          }
                                      }"
                                      @submit.prevent="deleteConnection"
                                      class="inline">
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-xs font-medium">
                                        <i class="fas fa-trash-alt mr-1"></i>Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Empty State -->
                @if(count($connections) === 0)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 p-6 lg:p-12 text-center">
                    <div class="mx-auto h-16 w-16 lg:h-24 lg:w-24 text-gray-400 dark:text-gray-200 mb-4">
                        <i class="fas fa-building text-3xl lg:text-5xl"></i>
                    </div>
                    <h3 class="text-base lg:text-lg font-medium text-gray-900 dark:text-gray-100 mb-1">No connections yet</h3>
                    <p class="text-gray-500 dark:text-gray-300 mb-4 lg:mb-6 text-sm lg:text-base">You haven't connected with any companies yet.</p>
                    <a href="{{ route('students.showConnection', ['id' => $student->id_student]) }}" 
                       class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Browse Companies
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