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
            <!-- Hero Section -->
            <section class="w-full px-8">
                <div class="flex flex-col-reverse lg:flex-row justify-between items-center w-full">
                    <div class="max-w-2xl">
                        <h1 class="text-xl lg:text-4xl font-medium leading-snug text-center lg:text-left">
                            Rekrut <span class="font-bold">Talenta Magang</span><br>
                            Terlatih yang Telah Melalui<br>
                            <span class="font-bold">Kurasi</span> dan <span class="font-bold">Pembekalan</span><br>
                            <span class="font-bold">Kompetensi</span> Bersama <span class="font-bold">Sigma</span>.
                        </h1>
                    </div>
                    <div>
                        <img src="{{ asset('homepage/foto_aji.png') }}" alt="Foto Aji" class="w-64 lg:w-96">
                    </div>
                </div>
            </section>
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
