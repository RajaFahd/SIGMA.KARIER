<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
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
        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            @include('student.template.navbar')

            <!-- Alert Container -->
            <div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-xs"></div>

            <section class="flex flex-col lg:flex-row lg:justify-between gap-4 mt-8 px-6">
                <!-- Title Section -->
                <div class="text-center lg:text-left">
                    <h1 class="text-2xl font-bold">Connection</h1>
                    <h2 class="text-xl font-medium">View all your connections</h2>
                </div>

                <!-- Search Form -->
                <form method="GET" id="search-form" class="w-full lg:w-auto text-center">
                    <div class="flex gap-2 lg:gap-4">
                        <input 
                            type="text"
                            name="search" 
                            value="{{ request('search') }}" 
                            placeholder="Search company..." 
                            class="flex h-10 lg:h-12 border-2 border-[#081F5C] dark:border-[#FEFCFF] dark:bg-transparent rounded-full px-4 py-2 text-sm lg:text-base" 
                            id="search-input"
                        />
                        <button type="submit" class="text-[#081F5C] dark:text-[#FEFCFF] text-2xl lg:text-4xl my-auto">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>                    
                    </div>
                </form>
            </section>

            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6 mt-6 px-6">
                @foreach ($companies as $company)
                    <div class="bg-[#FEFCFF] dark:bg-gray-800 rounded-2xl shadow-lg p-4 lg:p-6 flex flex-col justify-between">
                        <div>
                            <!-- Company Logo -->
                            <div class="flex items-center gap-3 mb-3">
                                @if($company->img)
                                    <img src="{{ asset('storage/' . ($company->img ?? 'default-img.png')) }}" alt="Company Logo" class="h-8 lg:h-10 w-auto">
                                @else
                                    <div class="h-8 lg:h-10 w-8 lg:w-10 rounded-md bg-gray-200 flex items-center justify-center">
                                        <i class="fas fa-building text-gray-500 text-sm lg:text-base"></i>
                                    </div>
                                @endif
                                <h3 class="text-lg lg:text-2xl font-semibold">
                                    {{ $company->name ?? 'No Company' }}
                                </h3>
                            </div>

                            <!-- Industry Tag -->
                            <span class="inline-block text-xs bg-[#081F5C] dark:bg-gray-950 text-[#FEFCFF] px-2 lg:px-3 py-1 rounded-full mb-2">
                                {{ $company->industry }}
                            </span>

                            <!-- Location -->
                            <p class="text-sm lg:text-md mb-2 flex items-center gap-2">
                                <i class="fa-solid fa-location-dot text-xs lg:text-sm"></i>
                                <span class="truncate">{{ $company->address }}</span>
                            </p>

                            <!-- Description -->
                            <p class="text-xs lg:text-sm mb-3 line-clamp-3">
                                {{ Str::limit($company->desc, 120) }}
                            </p>
                        </div>
                        
                        <!-- Add Connection Button -->
                        <div class="mt-3 lg:mt-4">
                            <a href="{{ route('students.showDetailCompany', ['id' => $student->id_student, 'id_company' => $company->id_company]) }}" class="text-blue-600 dark:text-blue-400 text-sm underline">Detail</a>
                            <form method="POST" action="{{ route('students.createConnection', ['id' => $student->id_student, 'companyId' => $company->id_company]) }}" 
                                  class="connection-form" 
                                  data-company-id="{{ $company->id_company }}">
                                @csrf
                                <input type="hidden" name="requested_by" value="student">
                                <button 
                                    type="submit"
                                    class="w-full bg-[#081F5C] dark:bg-blue-500 dark:hover:bg-blue-700 text-[#FEFCFF] py-2 px-3 lg:px-4 rounded-full hover:bg-[#0a2c7c] transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed text-sm lg:text-base mt-4"
                                >
                                    <span class="submit-text">Add Connection</span>
                                    <span class="loading-text hidden items-center justify-center">
                                        <i class="fas fa-spinner fa-spin mr-1 lg:mr-2"></i> Processing...
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </section>
            <!-- Pagination -->
            <div class="m-6">
              {{ $companies->withQueryString()->links() }}
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alertContainer = document.getElementById('alertContainer');
            
            // Handle form submissions
            document.querySelectorAll('.connection-form').forEach(form => {
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    const companyId = this.dataset.companyId;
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
                alert.className = `alert flex justify-between items-start mb-4 p-4 rounded-lg shadow-lg ${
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