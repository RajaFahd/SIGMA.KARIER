<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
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
    <title>SIGMA-Mentor</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    <div class="flex">
        @include('mentor.template.sidebar')

        <!-- Main Content -->
        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            @include('mentor.template.navbar')

            <!-- Header -->
            <div class="flex justify-between items-center mb-6 p-6 border-b">
                <h1 class="text-2xl font-bold">Mentorship Detail</h1>
                <a href="{{ route('mentors.showMentorship', [ 'id' => $mentor->id_mentor]) }}"
                   class="px-4 py-2 bg-[#081F5C] dark:bg-gray-800 text-white rounded-lg shadow hover:bg-[#0A2A80] dark:hover:bg-gray-700 flex items-center gap-2">
                    <i class="fa fa-arrow-left"></i>
                    <span>Back</span>
                </a>
            </div>

            <!-- Content Card -->
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6 mx-6 space-y-6">
                <div class="flex justify-between">
                    <div>
                        <h2 class="text-lg font-semibold">{{ $mentorship->topic }}</h2>
                    </div>
                    <!-- Status -->
                    <div>
                        <p class="text-xs px-3 py-1 rounded-full font-semibold 
                          {{ $mentorship->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                          {{ $mentorship->status === 'ongoing' ? 'bg-blue-100 text-blue-800' : '' }}
                          {{ $mentorship->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                          {{ $mentorship->status === 'canceled' ? 'bg-red-100 text-red-800' : '' }}">
                          {{ ucfirst($mentorship->status) }}
                        </p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Mentor -->
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-300">Mentor</p>
                        <p class="font-medium">{{ $mentorship->mentor->first()->full_name ?? '-' }}</p>
                    </div>

                    <!-- Student-->
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-300">Student</p>
                        <p class="font-medium">
                            {{ $mentorship->student->first()->full_name  ?? '-' }}
                        </p>
                    </div>

                    <!-- Topic -->
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-300">Price</p>
                        <p class="font-medium">{{ $mentorship->price }}</p>
                    </div>
                    <!-- Date -->
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-300">Date</p>
                        <p class="font-medium">{{ $mentorship->date }}</p>
                    </div>
                    <!-- Start Time -->
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-300">Start Time</p>
                        <p class="font-medium">{{ $mentorship->start_time }}</p>
                    </div>


                    <!-- End Time -->
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-300">End Time</p>
                        <p class="font-medium">{{ $mentorship->end_time }}</p>
                    </div>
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