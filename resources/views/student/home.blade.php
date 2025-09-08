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
        <!-- Main Content -->
        <main class="flex-1 pb-6 w-screen ml-0 lg:ml-64">
            <!-- Navbar -->
            @include('student.template.navbar')
            
            <!-- Hero Section -->
            <section class="w-auto lg:w-full bg-[#FEFCFF] text-[#081F5C] px-6 py-6 dark:bg-gray-950 dark:text-[#FEFCFF]">
                <div class="flex justify-between items-center w-full">
                    <div class="max-w-2xl">
                        <h1 class="text-lg lg:text-4xl font-medium leading-snug">
                            Mulai Perjalanan <span class="font-bold">Profesionalmu</span><br>
                            Lewat <span class="font-bold">Layanan Magang</span> dan<br>
                            <span class="font-bold">Mentoring</span> di <span class="font-bold">Sigma</span>.
                        </h1>
                    </div>
                    <div>
                        <img src="{{ asset('homepage/foto_aji.png') }}" alt="Foto Aji" class="w-64">
                    </div>
                </div>
            </section>

            <!-- Filter and Search -->
            <form method="GET" id="filter-form" class="w-auto flex justify-end items-start px-6 mb-6">
                <input type="hidden" name="filters" id="filters-input" />
                <div class="flex flex-col items-end gap-3 w-full">
                    <!-- Filter dan Search Bar (sejajar di kanan) -->
                    <div class="flex items-center gap-4 justify-end w-full">
                        <div class="relative">
                            <!-- Filter Button -->
                            <button type="button" id="filter-button" class="inline-flex justify-center text-2xl lg:text-4xl py-2 focus:outline-none">
                                <i class="fa-solid fa-filter"></i>
                            </button>

                            <!-- Filter Dropdown -->
                            <div id="filter-dropdown" class="w-64 text-lg lg:text-xl fixed lg:absolute left-1/2 transform -translate-x-1/2 lg:left-0 lg:transform-none mt-2 text-[#081F5C] bg-[#FEFCFF] border border-[#081F5C] rounded-lg shadow-lg p-4 hidden z-50 lg:z-10">
                                <label class="block mb-2">Choose Filter:</label>
                                <select name="type" id="filter-select" class="w-full border px-2 py-1 rounded mb-2 bg-[#FEFCFF] text-[#081F5C]">
                                    <option disabled selected value="">-- Choose Filter --</option>
                                    <option value="paid">Paid</option>
                                    <option value="unpaid">Unpaid</option>
                                    <option value="remote">Remote</option>
                                    <option value="onsite">Onsite</option>
                                    <option value="hybrid">Hybrid</option>
                                </select>

                                <input name="location" id="custom-location" class="w-full border px-2 py-1 rounded mb-2" type="text" placeholder="Location"/>
                                <button type="button" id="apply-filter" class="bg-[#081F5C] text-[#FEFCFF] px-3 py-1 rounded w-full">Apply</button>
                            </div>
                        </div>

                        <!-- Search Bar -->
                        <div class="flex items-center gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="w-32 lg:w-full border-2 border-[#081F5C] dark:border-[#FEFCFF] bg-transparent rounded-full px-3 py-2 lg:px-4 lg:py-2 text-sm lg:text-base" />
                            <button type="button" id="search-button" class="text-2xl lg:text-4xl">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Filter Tags (ditempatkan di bawah, full width) -->
                    <div class="flex flex-wrap justify-end gap-2 w-full" id="filter-container">
                        <!-- Filter tags will be added here -->
                    </div>
                </div>
            </form>
            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 px-6">
                @foreach ($job_listings as $job)
                <div class="relative bg-[#FEFCFF] text-[#081F5C] rounded-2xl shadow-md p-6 flex flex-col h-full dark:bg-gray-800 dark:text-[#FEFCFF]">
                    <!-- Div 1 - Always at the top -->
                    <div class="mb-4">
                        <div class="items-center gap-3 mb-2">
                            @if($job->company->img)
                                <img src="{{ asset('storage/' . ($job->company->img ?? 'default-img.png')) }}" alt="Company Logo" class="h-10 w-auto mb-2">
                            @else
                                <div class="h-10 w-20 rounded-md bg-gray-200 flex items-center justify-center mb-2">
                                    <i class="fas fa-font-awesome text-gray-500"></i>
                                </div>
                            @endif
                            <h3 class="font-semibold text-2xl">{{ $job->company->name ?? 'No Company' }}</h3>
                        </div>
                        <p class="text-3xl font-bold mb-2">{{ $job->title }}</p>
                    </div>
                    <!-- Div 2 - Always at the bottom -->
                    <div class="mt-auto">
                        <p class="text-sm gap-2 flex items-center">
                            <i class="fa-solid fa-location-dot"></i>
                            <span>{{ $job->location }}</span>
                        </p>
                        <div class="flex flex-wrap gap-2 my-3">
                            <span class="text-xs bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-950 px-2 py-1 rounded-full">{{ $job->type_work }}</span>
                            <span class="text-xs bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-950 px-2 py-1 rounded-full">{{ $job->type_paid }}</span>
                            <span class="text-xs bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-950 px-2 py-1 rounded-full">{{ $job->quota }} quota</span>
                        </div>
                        <p class="text-sm mb-3">
                            Deadline: <strong class="text-red-500">{{ \Carbon\Carbon::parse($job->deadline)->format('d F Y') }}</strong>
                        </p>
                        <div class="flex justify-between">
                            <a href="{{ route('students.showJobDetail', ['id' => auth()->user()->student->id_student, 'id_job' => $job->id_job]) }}" 
                               class="inline-block bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-950 text-sm px-4 py-2 rounded-lg hover:bg-[#0a2a85] transition-colors">
                                More Information →
                            </a>
                        </div>
                    </div>
                    @if($job->status == 'verified')
                        <span class="absolute top-8 right-0 bg-green-400 text-white text-xs font-medium px-3 py-1 rounded-s-full shadow">
                            Mitra
                        </span>
                    @endif
                </div>
                @endforeach
            </section>
            <!-- Pagination -->
            <div class="m-6">
              {{ $job_listings->withQueryString()->links() }}
            </div>
        </main>
    </div>
    <script>
      const filterButton = document.getElementById('filter-button');
      const filterDropdown = document.getElementById('filter-dropdown');
      const applyFilter = document.getElementById('apply-filter');
      const filterSelect = document.getElementById('filter-select');
      const customLocation = document.getElementById('custom-location');
      const filterContainer = document.getElementById('filter-container');
      const filtersInput = document.getElementById('filters-input');
      const searchButton = document.getElementById('search-button');
      const filterForm = document.getElementById('filter-form');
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
      // Toggle dropdown
      filterButton.addEventListener('click', () => {
        filterDropdown.classList.toggle('hidden');
      });
    
      // Apply filter (just display, no submit)
      applyFilter.addEventListener('click', (e) => {
        e.preventDefault();
        const value = filterSelect.value;
        const location = customLocation.value.trim();
      
        if (value && !isTagAlreadyAdded(value)) {
          addFilterTag(value);
        }
      
        if (location !== '' && !isTagAlreadyAdded(location)) {
          addFilterTag(location);
        }
      
        filterDropdown.classList.add('hidden');
        filterSelect.selectedIndex = 0;
        customLocation.value = '';
      });
    
      // Search button - collect filters and submit
      searchButton.addEventListener('click', () => {
        const tags = Array.from(filterContainer.querySelectorAll('span')).map(span => span.textContent);
        filtersInput.value = tags.join(',');
        filterForm.submit();
      });

      // Add filter tag to DOM
      function addFilterTag(text) {
        const tag = document.createElement('div');
        tag.className = 'bg-[#081F5C] text-[#FEFCFF] px-3 py-1 rounded-full text-sm flex items-center space-x-2';
        tag.innerHTML = `
          <span>${text}</span>
          <button type="button" onclick="this.parentElement.remove()">
            <i class="fa-solid fa-xmark text-white text-xs"></i>
          </button>
        `;
        filterContainer.appendChild(tag);
      }
    
      // Prevent duplicate tags
      function isTagAlreadyAdded(text) {
        return Array.from(filterContainer.querySelectorAll('span')).some(span => span.textContent === text);
      }
      // Inisialisasi Alpine.js untuk sidebar (jika diperlukan)
      document.addEventListener('alpine:init', () => {
          Alpine.data('sidebar', () => ({
              open: window.innerWidth >= 1024, // Sesuai dengan breakpoint lg
              toggleSidebar() {
                  this.open = !this.open;
              }
          }));
      });
    </script>
</body>
</html>
