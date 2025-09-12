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

            <!-- Greeting -->
            <div class="bg-[#081F5C] dark:bg-gray-800 text-white p-6 rounded-xl m-6">
                <h2 class="text-2xl font-bold">Hallo, {{ $mentor->full_name }}!</h2>
                <p class="text-sm mt-1">Ready to guide future talents through mentorship with Sigma ?</p>
            </div>

            <!-- Mentorship Count & Profile -->
            <div class="flex flex-col lg:flex-row gap-8 items-center lg:items-start mb-8 px-6">
                <!-- Profile Image -->
                <div class="w-36 h-36 rounded-full overflow-hidden bg-gray-200 flex justify-center items-center">
                    @if($mentor->first() && $mentor->first()->img)
                        <img src="{{ asset('storage/' . $mentor->img) }}" alt="Profile Image" class="w-full h-full object-cover">
                    @else
                        <div class="text-5xl w-full h-full object-cover rounded-full bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-user text-gray-500"></i>
                        </div>
                    @endif
                </div>

                <!-- Info -->
                <div class="flex-1">
                    <h4 class="font-semibold mb-2">PROFIL</h4>
                    <p class="text-sm text-justify leading-relaxed">
                        {{ $mentor->bio }}
                    </p>
                </div>
            </div>

            <!-- Personal Info -->
            <div class="m-6 grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div>
                    <h5 class="font-bold mb-1">Nama Lengkap</h5>
                    <p>{{ $mentor->full_name }}</p>

                    <h5 class="font-bold mt-4 mb-1">Email</h5>
                    <p>{{ $mentor->user->email ?? '-' }}</p>

                    <h5 class="font-bold mt-4 mb-1">Nomor Handphone</h5>
                    <p>(+62){{ $mentor->phone }}</p>
                </div>

                <div>
                    <h5 class="font-bold mb-1">Keahlian</h5>
                    <p>{{ $mentor->expertise ?? '-' }}</p>
                    <div class="text-left mt-8">
                        <a href="{{ route('mentors.editProfile', ['id' => $mentor->id_mentor]) }}" class="bg-[#081F5C] dark:bg-blue-500 text-white px-4 py-2 rounded-md text-sm">Update</a>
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