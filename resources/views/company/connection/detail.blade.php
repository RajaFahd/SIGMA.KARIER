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
      .skill-badge {
        @apply bg-gray-200 px-2 py-1 rounded text-xs;
      }
    </style>
    <title>SIGMA-Company</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    <div class="flex">
        @include('company.template.sidebar')
        
        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            @include('company.template.navbar')
            
            <!-- Welcome Box -->
            <div class="bg-[#081F5C] dark:bg-gray-800 text-[#FEFCFF] rounded-lg p-4 sm:p-6 m-4 sm:m-6">
                <h3 class="text-lg sm:text-xl font-semibold">Student Detail</h3>
                <p class="text-xs sm:text-sm mt-1">
                    View detailed information about {{ $student->full_name }}
                </p>
            </div>

            <!-- Profile Section -->
            <div class="mt-6 sm:mt-8 flex flex-col md:flex-row gap-6 px-4 sm:px-6">
                <!-- Profile Info -->
                <div class="w-full md:w-1/4 text-center">
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full overflow-hidden bg-gray-200 flex justify-center items-center mx-auto">
                        @if($student && $student->img)
                            <img src="{{ asset('storage/' . ($student->img ?? null)) }}" 
                                 alt="Foto {{ $student->full_name }}" 
                                 class="rounded-full w-24 h-24 sm:w-28 sm:h-28 mx-auto object-cover">
                        @else
                            <div class="text-3xl sm:text-4xl w-full h-full object-cover rounded-full bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-user text-gray-500"></i>
                            </div>
                        @endif
                    </div>
                    <p class="font-semibold mt-2 text-sm sm:text-base">{{ $student->full_name }}</p>
                </div>

                <!-- Profile Stats -->
                <div class="w-full md:w-3/4">
                    <div class="flex flex-col sm:flex-row sm:gap-10 mt-4 text-center sm:text-left">
                        <div>
                            <i class="fa-solid fa-graduation-cap text-2xl sm:text-3xl"></i>
                            <p class="font-bold text-base sm:text-lg">{{ $student->university }}</p>
                            <p class="text-xs sm:text-sm">{{ $student->major }}</p>
                        </div>
                    </div>

                    <h4 class="font-bold my-3 text-sm sm:text-base">ABOUT</h4>
                    <p class="text-xs sm:text-sm leading-relaxed">{{ $student->desc }}</p>
                </div>
            </div>

            <!-- Information Section -->
            <div class="mt-8 sm:mt-10 grid grid-cols-1 md:grid-cols-2 gap-6 text-xs sm:text-sm px-4 sm:px-6">
                <div class="space-y-2">
                    <h5 class="font-bold mb-3 text-base sm:text-lg">BASIC INFORMATION</h5>
                    <p><strong>Full Name:</strong> {{ $student->full_name }}</p>
                    <p><strong>Gender:</strong> {{ ucfirst($student->gender) }}</p>
                    <p><strong>Birth Date:</strong> {{ \Carbon\Carbon::parse($student->birth_date)->format('d F Y') }}</p>
                    <p><strong>Email:</strong> {{ $student->user->email }}</p>
                    <p><strong>Phone:</strong> (+62){{ $student->phone }}</p>
                    <p><strong>Address:</strong> {{ $student->address }}</p>
                    <p><strong>LinkedIn:</strong>
                        @if($student->sosmed)
                            <a href="{{ $student->sosmed }}" class="text-blue-600 underline ml-1 break-all">View Profile</a>
                        @else
                            <span class="text-gray-500">Not provided</span>
                        @endif
                    </p>
                </div>

                <div class="space-y-2">
                    <p class="mt-2"><strong>Experience:</strong></p>
                    <div class="text-xs lg:text-sm" style="white-space: pre-line">{{ $student->experience }}</div>

                    @php
                        $skills = [];
                        $positions = [];
                        foreach ($student->field as $fields) {
                            $fieldkills = explode(',', $fields->skill);
                            $fieldsPositions = explode(',', $fields->position);
                        
                            $skills = array_merge($skills, array_map('trim', $fieldkills));
                            $positions = array_merge($positions, array_map('trim', $fieldsPositions));
                        }
                        $skills = array_unique($skills);
                        $positions = array_unique($positions);
                    @endphp
                    
                    <p class="mt-2"><strong>Skills:</strong></p>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($skills as $skill)
                            <span class="bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded text-xs">{{ $skill }}</span>
                        @empty
                            <span class="text-gray-50 dark:bg-gray-300 italic text-xs">No skills listed</span>
                        @endforelse
                    </div>
                    
                    <p class="mt-2"><strong>Positions:</strong></p>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($positions as $position)
                            <span class="bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded text-xs">{{ $position }}</span>
                        @empty
                            <span class="text-gray-500 dark:bg-gray-300 italic text-xs">No positions listed</span>
                        @endforelse
                    </div>
                    
                    <p class="mt-2"><strong>CV:</strong>
                        @if($student->cv)
                            <a href="{{ asset('storage/' . $student->cv) }}" class="text-blue-600 dark:text-blue-300 underline ml-1">Download</a>
                        @else
                            <span class="text-gray-500">Not provided</span>
                        @endif
                    </p>
                    
                    <p><strong>Portfolio:</strong>
                        @if($student->portfolio)
                            <a href="{{ asset('storage/' . $student->portfolio) }}" class="text-blue-600 dark:text-blue-300 underline ml-1">Download</a>
                        @else
                            <span class="text-gray-500">Not provided</span>
                        @endif
                    </p>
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