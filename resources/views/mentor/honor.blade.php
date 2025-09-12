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
    <title>SIGMA-Mentor</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
  <div class="flex">
    @include('mentor.template.sidebar')

    <main class="flex-1 pb-6 ml-0 lg:ml-64">
      @include('mentor.template.navbar')
        <div class="flex justify-between items-center mb-6 px-6">
            <div>
                <h1 class="text-2xl font-bold">Honor</h1>
                <p class="text-sm text-gray-600 dark:text-gray-300">Overview all honors</p>
            </div>
        </div>

        <div class="bg-white shadow dark:shadow-gray-600 mx-6 my-4">
            <!-- Table (desktop) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 dark:bg-gray-800 text-left">
                        <tr>
                            <th class="w-[20%] p-4 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Mentor</th>
                            <th class="w-[20%] p-4 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Title</th>
                            <th class="w-[25%] p-4 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Description</th>
                            <th class="w-[15%] p-4 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Date Awarded</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($honors as $honor)
                        <tr class="border-b dark:bg-gray-700 dark:text-gray-300">
                            <td class="px-4 py-2">{{ $honor->mentor->full_name ?? 'N/A' }}</td>
                            <td class="px-4 py-2">{{ $honor->title }}</td>
                            <td class="px-4 py-2">{{ Str::limit($honor->desc, 50) }}</td>
                            <td class="px-4 py-2">
                                {{ \Carbon\Carbon::parse($honor->date_awarded)->format('d-m-Y') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 dark:bg-gray-700 text-gray-500 dark:text-gray-300">No honors found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Card (mobile) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:hidden">
                @forelse($honors as $honor)
                <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-xl shadow-sm border hover:shadow-md transition">
                    <h3 class="text-lg font-semibold mb-2">
                        {{ $honor->title }}
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">
                        <span class="font-medium">Mentor:</span> {{ $honor->mentor->full_name ?? 'N/A' }}
                    </p>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">
                        <span class="font-medium">Description:</span> {{ Str::limit($honor->desc, 80) }}
                    </p>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        <span class="font-medium">Date:</span> 
                        {{ \Carbon\Carbon::parse($honor->date_awarded)->format('d-m-Y') }}
                    </p>
                </div>
                @empty
                <p class="text-center text-gray-500 dark:text-gray-300 dark:bg-gray-800 col-span-2 py-4">No honors found.</p>
                @endforelse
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
