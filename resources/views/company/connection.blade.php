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
    <title>SIGMA-Company</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    <div class="flex">
        @include('company.template.sidebar')
        
        <!-- Main Content -->
        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            @include('company.template.navbar')
            
            <!-- Alert Container -->
            <div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-xs"></div>

            <section class="flex flex-col lg:flex-row lg:items-center lg:justify-between mt-4 px-4 lg:px-6 gap-4">
                <!-- Title Section -->
                <div class="text-center lg:text-left">
                    <h1 class="text-2xl font-bold">Connection</h1>
                    <h2 class="text-lg lg:text-xl font-medium">View all your connections</h2>
                </div>
            
                <!-- Search Form -->
                <form method="GET" action="" id="search-form" class="flex w-full lg:w-auto gap-2">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Search student..." 
                        value="{{ request('search') }}"
                        class="flex-1 lg:flex-none h-10 lg:h-12 border-2 border-[#081F5C] dark:border-[#FEFCFF] bg-transparent rounded-full px-4 py-2 text-sm lg:text-base"
                    />
                    <button 
                        type="submit" 
                        class="text-[#081F5C] dark:text-[#FEFCFF] text-2xl lg:text-3xl my-auto"
                    >
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>
            </section>
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6 px-6">
                @forelse ($students as $student)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-start gap-4">
                                <div class="h-16 w-16 rounded-full overflow-hidden mb-4">
                                    @if($student && $student->img)
                                        <img src="{{ asset('storage/' . ($student->img ?? 'default.jpg')) }}" alt="Foto {{ $student->full_name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="text-2xl h-full w-full object-cover rounded-full bg-gray-200 flex items-center justify-center">
                                            <i class="fas fa-user text-gray-500"></i>
                                        </div>
                                    @endif
                                </div>
                                <h3 class="text-2xl font-semibold mb-1">
                                    {{ $student->full_name }}
                                </h3>
                            </div>
                            <span class="inline-block text-xs bg-[#081F5C] text-white dark:bg-gray-950 dark:text-[#FEFCFF]  px-3 py-1 rounded-full mb-2">
                                {{ $student->university }}
                            </span>

                            @if($student->field && $student->field->isNotEmpty())
                                <div class="mt-2">
                                    <span class="text-sm font-semibold">Positions: </span>
                                    <span class="text-sm text-gray-600 dark:text-gray-300">
                                        {{ $student->field->first()->position }}
                                    </span>
                                </div>
                            @endif

                            <div class="flex items-center text-sm text-[#081F5C] dark:text-[#FEFCFF] mb-2 gap-1">
                                <i class="fa-solid fa-location-dot"></i>
                                <span>{{ $student->address }}</span>
                            </div>
                        </div>

                        <div class="mt-4 flex justify-between">
                            <a href="{{ route('companies.showDetail', ['id' => $company->id_company, 'studentId' => $student->id_student]) }}" class="my-auto text-blue-600 dark:text-blue-300 underline">View Detail</a>
                            
                            <form method="POST" 
                                  action="{{ route('companies.createConnection', ['id' => $company->id_company, 'studentId' => $student->id_student]) }}" 
                                  class="connection-form"
                                  data-student-id="{{ $student->id_student }}">
                                @csrf
                                <input type="hidden" name="requested_by" value="company">
                                <button 
                                    type="submit"
                                    class="w-full bg-[#081F5C] dark:bg-blue-500 text-white py-2 px-4 rounded-full hover:bg-[#0a2c7c] dark:hover:bg-blue-700 transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <span class="submit-text">Add Connection</span>
                                    <span class="loading-text hidden items-center justify-center">
                                        <i class="fas fa-spinner fa-spin mr-2"></i> Processing...
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        @if(request('search'))
                            <p class="text-gray-500 dark:text-gray-300 text-lg">Pencarian tidak ditemukan</p>
                            <a href="{{ route('companies.showConnection', ['id' => $company->id_company]) }}" 
                               class="text-white mt-2 inline-block bg-blue-600 rounded-full px-4 py-2">
                                Clear search
                            </a>
                        @else
                            <p class="text-gray-500 text-lg">Tidak ada data mahasiswa</p>
                        @endif
                    </div>
                @endforelse
            </section>
            <!-- Pagination -->
            <div class="m-6">
              {{ $students->withQueryString()->links() }}
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alertContainer = document.getElementById('alertContainer');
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
            
            // Handle form submissions
            document.querySelectorAll('.connection-form').forEach(form => {
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    const studentId = this.dataset.studentId;
                    const button = this.querySelector('button[type="submit"]');
                    const submitText = this.querySelector('.submit-text');
                    const loadingText = this.querySelector('.loading-text');
                    
                    // Show loading state
                    button.disabled = true;
                    submitText.classList.add('hidden');
                    loadingText.classList.remove('hidden');
                    
                    try {
                        const response = await fetch(this.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.querySelector('input[name="_token"]').value
                            },
                            body: new FormData(this)
                        });
                        
                        const data = await response.json();
                        
                        if (response.ok) {
                            showAlert('success', data.message || 'Connection request sent successfully');
                        } else {
                            throw new Error(data.message || 'Failed to add connection');
                        }
                    } catch (error) {
                        showAlert('error', error.message);
                    } finally {
                        // Reset button state
                        button.disabled = false;
                        submitText.classList.remove('hidden');
                        loadingText.classList.add('hidden');
                    }
                });
            });
            
            function showAlert(type, message) {
                const alert = document.createElement('div');
                alert.className = `flex justify-between items-start mb-4 p-4 rounded-lg shadow-lg ${
                    type === 'success' 
                        ? 'bg-green-100 border border-green-400 text-green-700' 
                        : 'bg-red-100 border border-red-400 text-red-700'
                }`;
                
                alert.innerHTML = `
                    <div class="flex-1">
                        <strong class="font-semibold">${type === 'success' ? 'Success!' : 'Error!'}</strong>
                        <span class="block sm:inline">${message}</span>
                    </div>
                    <button class="ml-4 ${type === 'success' ? 'text-green-500 hover:text-green-700' : 'text-red-500 hover:text-red-700'}">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                `;
                
                // Add animation
                alert.style.animation = 'slideIn 0.3s ease-out';
                
                // Add close button functionality
                alert.querySelector('button').addEventListener('click', () => {
                    alert.style.animation = 'fadeOut 0.3s ease-out';
                    setTimeout(() => alert.remove(), 300);
                });
                
                alertContainer.appendChild(alert);
                
                // Auto-remove after 5 seconds
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.style.animation = 'fadeOut 0.3s ease-out';
                        setTimeout(() => alert.remove(), 300);
                    }
                }, 5000);
            }
        });
    </script>

    <style>
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    </style>
</body>
</html>