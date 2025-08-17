<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SIGMA - Manage Students</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-[#FEFCFF]">
  <div class="flex">
    <aside class="w-64 bg-[#FEFCFF] h-screen shadow-md p-6 flex flex-col justify-between fixed top-0 left-0 z-50">
        <!-- Bagian atas -->
        <div>
            <img class="h-12 mb-12" src="{{ asset('logo/logo_side.png') }}" alt="SIGMA Logo">
            <nav class="flex flex-col gap-6 text-sm font-bold text-[#081F5C]">
                <a href="../home" class="hover:bg-[#FFF3B0] px-4 py-2 rounded-lg flex"><i class="fa-solid fa-house h-4 mr-5 mt-1"></i>Home</a>
                <a href="../manage-student" class="hover:bg-[#FFF3B0] px-4 py-2 rounded-lg flex"><i class="fa-solid fa-user-graduate h-4 mr-6 mt-1"></i>Manage Student</a>
                <a href="../manage-mentor" class="hover:bg-[#FFF3B0] px-4 py-2 rounded-lg flex"><i class="fa-solid fa-chalkboard-user h-4 mr-5 mt-1"></i>Manage Mentor</a>
                <a href="../manage-company" class="hover:bg-[#FFF3B0] px-4 py-2 rounded-lg flex"><i class="fa-solid fa-building h-4 mr-7 mt-1"></i>Manage Company</a>
                <a href="../manage-job" class="hover:bg-[#FFF3B0] px-4 py-2 rounded-lg flex"><i class="fa-solid fa-file-invoice h-4 mr-7 mt-1"></i>Manage Job</a>
                <a href="../manage-mentorship" class="hover:bg-[#FFF3B0] px-4 py-2 rounded-lg flex"><i class="fa-solid fa-graduation-cap h-4 mr-5 mt-1"></i>Manage Mentorship</a>
            </nav>
        </div>
    
        <!-- Bagian bawah -->
        <div class="bg-[#081F5C] rounded-4xl w-48 h-48 p-6 text-center relative mx-auto">
            <div class="absolute -top-10 left-1/2 transform -translate-x-1/2 bg-[#FFF3B0] w-20 h-20 rounded-full flex items-center justify-center">
                <i class="fa-solid fa-circle-question text-[#081F5C] text-5xl"></i>
            </div>
    
            <p class="mt-10 text-lg font-bold text-[#FEFCFF]">HELP CENTER</p>
            <p class="text-xs text-[#FEFCFF] mt-1">Have a problem?</p>
            <p class="text-xs text-[#FEFCFF]">Send us a message!</p>
    
            <button class="bg-[#FFF3B0] text-[#081F5C] mt-4 py-2 px-4 rounded-full text-xs font-semibold hover:bg-[#f0e29b] transition">
                Go to help center
            </button>
        </div>
    </aside>

    <main class="flex-1 p-6 ml-64">
      <div class="flex justify-between mb-6">
        <div>
          <h1 class="text-2xl font-bold text-[#081F5C]">Mentorship Detail</h1>

    </main>
  </div>
</body>
</html>
