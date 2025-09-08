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
        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            @include('student.template.navbar')
            <!-- Welcome Box -->
            <div class="bg-[#081F5C] dark:bg-gray-800 text-[#FEFCFF] rounded-lg mx-4 lg:mx-6 p-4 lg:p-6 mt-6">
                <h3 class="text-lg lg:text-xl font-semibold">Hai, {{ $student->full_name }}!</h3>
                <p class="text-xs lg:text-sm mt-1">"Ready to start your journey with mentorship and internship from Sigma?"</p>
            </div>

            <!-- Profile Section -->
            <div class="mt-6 lg:mt-8 flex flex-col lg:flex-row gap-4 lg:gap-6 px-4 lg:px-6">
                <!-- Profile Info -->
                <div class="w-full lg:w-1/4 text-center">
                    <div class="w-20 h-20 lg:w-24 lg:h-24 rounded-full overflow-hidden bg-gray-200 flex justify-center items-center mx-auto">
                        @if($student->img)
                            <img src="{{ asset('storage/' . ($student->img ?? 'default.jpg')) }}" alt="Foto {{ $student->full_name }}" class="rounded-full w-20 h-20 lg:w-24 lg:h-24 object-cover mx-auto">
                        @else
                            <div class="text-3xl lg:text-4xl w-20 h-20 lg:w-24 lg:h-24 object-cover rounded-full bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-user text-gray-500"></i>
                            </div>
                        @endif
                    </div>
                    <p class="font-semibold mt-2 text-sm lg:text-base">{{ $student->full_name }}</p>
                    <a href="{{ route('students.editProfile', ['id' => $student->id_student]) }}" class="bg-[#081F5C] dark:bg-blue-500 text-[#FEFCFF] mt-2 inline-block px-3 lg:px-4 py-1 rounded-lg text-sm lg:text-base">Update</a>
                </div>

                <!-- Profile Description -->
                <div class="w-full lg:w-3/4">
                    <div class="flex justify-around lg:justify-start lg:gap-10 mt-4">
                        <div class="text-center lg:text-start">
                            <a href="{{ route('students.profileApply', ['id' => $student->id_student]) }}" class="flex flex-col items-center lg:items-start">
                                <i class="fa-solid fa-file-invoice text-2xl lg:text-3xl"></i>
                                <p class="font-bold text-base lg:text-lg">{{ $applyCount }}</p>
                                <p class="text-xs lg:text-sm">Apply</p>
                            </a>
                        </div>
                        <div class="text-center lg:text-start">
                            <a href="{{ route('students.profileMentorship', ['id' => $student->id_student]) }}" class="flex flex-col items-center lg:items-start">
                                <i class="fa-solid fa-people-group text-2xl lg:text-3xl"></i>
                                <p class="font-bold text-base lg:text-lg">{{ $mentorshipCount }}</p>
                                <p class="text-xs lg:text-sm">Mentorship</p>
                            </a>
                        </div>
                        <div class="text-center lg:text-start">
                            <a href="{{ route('students.profileConnection', ['id' => $student->id_student]) }}" class="flex flex-col items-center lg:items-start">
                                <i class="fa-solid fa-people-arrows text-2xl lg:text-3xl"></i>
                                <p class="font-bold text-base lg:text-lg">{{ $connectionCount }}</p>
                                <p class="text-xs lg:text-sm">Connection</p>
                            </a>
                        </div>
                    </div>
                    <h4 class="font-bold my-2 text-sm lg:text-base">PROFILE</h4>
                    <p class="text-xs lg:text-sm">{{ $student->desc }}</p>
                </div>
            </div>

            <!-- Information Section -->
            <div class="mt-6 lg:mt-10 grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6 text-sm px-4 lg:px-6">
                <div class="space-y-2">
                    <h5 class="font-bold mb-3 text-base lg:text-lg">INFORMATION</h5>
                    <p class="text-xs lg:text-sm"><strong>Nama Lengkap:</strong> {{ $student->full_name }}</p>
                    <p class="text-xs lg:text-sm"><strong>Jenis Kelamin:</strong> {{ ucfirst($student->gender) }}</p>
                    <p class="text-xs lg:text-sm"><strong>Tanggal Lahir:</strong> {{ \Carbon\Carbon::parse($student->birth_date)->format('d F Y') }}</p>
                    <p class="text-xs lg:text-sm"><strong>Email:</strong> {{ $student->user->email }}</p>
                    <p class="text-xs lg:text-sm"><strong>No HP:</strong> (+62){{ $student->phone }}</p>
                    <p class="text-xs lg:text-sm"><strong>Alamat Domisili:</strong> {{ $student->address }}</p>
                    @php $sosmed = json_decode($student->sosmed, true); @endphp
                    <p class="text-xs lg:text-sm"><strong>Social Media:</strong>
                        @if($student->sosmed)
                            <a href="{{ $student->sosmed }}" class="text-blue-600 dark:text-blue-300 underline text-xs lg:text-sm">LinkedIn</a>
                        @endif
                    </p>
                </div>

                <div class="space-y-2">
                    <p class="text-xs lg:text-sm"><strong>Pendidikan:</strong> {{ $student->university }}</p>
                    <p class="text-xs lg:text-sm"><strong>Jurusan:</strong> {{ $student->major }}</p>
                    <p class="text-xs lg:text-sm"><strong>Pengalaman:</strong></p>
                    <div class="text-xs lg:text-sm" style="white-space: pre-line">{{ $student->experience }}</div>

                    @php
                        $skills = [];
                        $positions = [];
                        foreach ($student->field as $field) {
                            $fieldSkills = explode(',', $field->skill);
                            $fieldPositions = explode(',', $field->position);
                        
                            $skills = array_merge($skills, array_map('trim', $fieldSkills));
                            $positions = array_merge($positions, array_map('trim', $fieldPositions));
                        }
                    
                        // Hilangkan duplikat jika perlu
                        $skills = array_unique($skills);
                        $positions = array_unique($positions);
                    @endphp
                    
                    <p class="text-xs lg:text-sm"><strong>Keahlian:</strong></p>
                    <div class="flex flex-wrap gap-1 lg:gap-2">
                        @forelse ($skills as $skill)
                            <span class="bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded text-xs">{{ $skill }}</span>
                        @empty
                            <span class="text-gray-500 dark:text-gray-300 italic text-xs">Belum ada data</span>
                        @endforelse
                    </div>
                    
                    <p class="text-xs lg:text-sm"><strong>Position:</strong></p>
                    <div class="flex flex-wrap gap-1 lg:gap-2">
                        @forelse ($positions as $position)
                            <span class="bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded text-xs">{{ $position }}</span>
                        @empty
                            <span class="text-gray-500 dark:text-gray-300 italic text-xs">Belum ada data</span>
                        @endforelse
                    </div>
                    
                    <!-- CV dan Portofolio -->
                    <p class="text-xs lg:text-sm"><strong>Curriculum Vitae:</strong>
                        @if($student->cv)
                            <a href="{{ asset('storage/' . $student->cv) }}" class="ml-1 lg:ml-2 text-blue-600 dark:text-blue-300 underline text-xs lg:text-sm">Lihat CV</a>
                        @else
                            <span class="text-gray-500 italic text-xs">Tidak ada CV</span>
                        @endif
                    </p>
                    <p class="text-xs lg:text-sm"><strong>Portfolio:</strong>
                        @if($student->portfolio)
                            <a href="{{ asset('storage/' . $student->portfolio) }}" class="ml-1 lg:ml-2 text-blue-600 dark:text-blue-300 underline text-xs lg:text-sm">Lihat Portofolio</a>
                        @else
                            <span class="text-gray-500 italic text-xs">Tidak ada portofolio</span>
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