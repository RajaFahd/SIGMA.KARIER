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

        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            @include('student.template.navbar')

            <!-- Greeting -->
            <div class="bg-[#081F5C] dark:bg-gray-800 text-[#FEFCFF] rounded-xl mx-4 lg:m-6 p-4 lg:p-6">
                <h2 class="text-xl lg:text-2xl font-bold">{{ $mentor->full_name }}</h2>
            </div>
            
            <!-- Mentorship Count & Profile -->
            <div class="flex flex-col lg:flex-row gap-6 items-center lg:items-start mb-6 lg:mb-8 p-6">
                <!-- Profile Image -->
                <div class="w-24 h-24 lg:w-36 lg:h-36 rounded-full overflow-hidden bg-gray-200 flex justify-center items-center mx-auto lg:mx-0">
                    @if ($mentor->img)
                        <img src="{{ asset('storage/' . $mentor->img) }}" alt="Profile Image" class="w-full h-full object-cover">
                    @else
                        <i class="text-xl lg:text-3xl fas fa-user text-gray-500"></i>
                    @endif
                </div>
            
                <!-- Info -->
                <div class="flex-1 text-center lg:text-left">
                    <h4 class="font-semibold mb-2 text-sm lg:text-base">PROFIL</h4>
                    <p class="text-xs lg:text-sm text-justify leading-relaxed">
                        {{ $mentor->bio }}
                    </p>
                </div>
            </div>
            
            <!-- Personal Info -->
            <div class="rounded-lg mx-6 grid grid-cols-1 gap-4 lg:gap-6 text-xs lg:text-sm mb-6 ">
                <!-- Column 1 -->
                <div class="space-y-3">
                    <div>
                        <h5 class="font-bold mb-1 text-sm lg:text-base">Nama Lengkap</h5>
                        <p class="text-xs lg:text-sm">{{ $mentor->full_name }}</p>
                    </div>
            
                    <div>
                        <h5 class="font-bold mb-1 text-sm lg:text-base">Email</h5>
                        <p class="text-xs lg:text-sm">{{ $mentor->user->email ?? '-' }}</p>
                    </div>
            
                    <div>
                        <h5 class="font-bold mb-1 text-sm lg:text-base">Nomor Handphone</h5>
                        <p class="text-xs lg:text-sm">(+62){{ $mentor->phone }}</p>
                    </div>
                </div>
            
                <!-- Column 2 -->
                <div>
                    <h5 class="font-bold mb-1 text-sm lg:text-base">Keahlian</h5>
                    <p class="text-xs lg:text-sm">{{ $mentor->expertise ?? '-' }}</p>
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