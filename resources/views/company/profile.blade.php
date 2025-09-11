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
          
        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            @include('company.template.navbar')
          
            <!-- Greeting Section -->
            <div class="bg-[#081F5C] dark:bg-gray-800 text-[#FEFCFF] mx-4 sm:mx-6 p-4 sm:p-6 rounded-xl my-4 sm:my-6">
                <h2 class="text-xl sm:text-2xl font-bold">Greetings, {{ $company->name }}!</h2>
                <p class="mt-1 text-xs sm:text-sm">
                    Collaborate with Sigma to engage promising talents ready for professional growth.
                </p>
            </div>
            
            <!-- Profile Overview -->
            <div class="flex flex-col md:flex-row items-center md:items-start gap-6 md:gap-8 mb-6 px-4 sm:px-6">
                <!-- Logo -->
                <div class="w-28 h-28 sm:w-36 sm:h-36 bg-[#FEFCFF] flex items-center justify-center overflow-hidden rounded-full">
                    @if($company && $company->img)
                        <img src="{{ asset('storage/'.$company->img) }}" alt="{{ $company->name }}" class="object-contain w-full h-full">
                    @else
                        <div class="text-4xl sm:text-5xl w-full h-full object-cover rounded-full bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-user text-gray-500"></i>
                        </div>
                    @endif
                </div>
            
                <!-- Info -->
                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-xl sm:text-2xl font-bold mb-2">
                        {{ strtoupper($company->name) }}
                    </h3>
            
                    <!-- Responsive Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm sm:text-md">
                        <div>
                            <p class="flex items-center justify-center md:justify-start">
                                <i class="fa-solid fa-industry mr-2 text-lg sm:text-2xl"></i>Industry
                            </p>
                            <p class="font-semibold">{{ $company->industry }}</p>
                        </div>
                        <div>
                            <p class="flex items-center justify-center md:justify-start">
                                <i class="fa-solid fa-briefcase mr-2 text-lg sm:text-2xl"></i>Vacancy
                            </p>
                            <p class="font-semibold">{{ $vacancyCount }}</p>
                        </div>
                        <div>
                            <a href="{{ route('companies.profileConnection', ['id' => $company->id_company]) }}">
                                <p class="flex items-center justify-center md:justify-start">
                                    <i class="fa-solid fa-users mr-2 text-lg sm:text-2xl"></i>Connection
                                </p>
                                <p class="font-semibold">{{ $connectionCount }}</p>
                            </a>
                        </div>
                        <div>
                            <p class="flex items-center justify-center md:justify-start">
                                <i class="fa-solid fa-location-dot mr-2 text-lg sm:text-2xl"></i>Location
                            </p>
                            <p class="font-semibold">{{ $company->address }}</p>
                        </div>
                    </div>
            
                    <a href="{{ route('companies.editProfile', ['id' => $company->id_company]) }}" 
                       class="mt-4 inline-block bg-[#081F5C] dark:bg-blue-500 dark:hover:bg-blue-600 text-[#FEFCFF] text-xs sm:text-sm px-3 sm:px-4 py-2 rounded-md">
                       Update
                    </a>
                </div>
            </div>
            
            <!-- Profile Section -->
            <div class="mb-4 sm:mb-6 px-4 sm:px-6">
                <h4 class="text-lg sm:text-xl font-bold mb-2">PROFILE</h4>
                <p class="text-xs sm:text-sm text-justify leading-relaxed">
                    {{ $company->desc }}
                </p>
            </div>
            
            <!-- Additional Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm px-4 sm:px-6">
                <div>
                    <p class="font-bold mb-1">Website</p>
                    <a href="{{ $company->website }}" class="text-blue-600 dark:text-blue-300 hover:underline break-all" target="_blank">
                        {{ $company->website }}
                    </a>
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
