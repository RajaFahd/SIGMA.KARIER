<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
    <title>SIGMA - Admin Dashboard</title>
</head>
<body class="bg-[#FEFCFF]">
    <div class="flex">
        @include('admin.template.sidebar')

        <!-- Main Content -->
        <main class="flex-1 p-6 ml-64">
            <div class="flex justify-between">
              <h1 class="text-2xl font-bold text-[#081F5C] mb-6">Welcome, Admin!</h1>
              <div>
                @include('admin.template.navbar')
              </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card: Total Students -->
                <div class="bg-white shadow-md rounded-xl p-6 text-[#081F5C]">
                    <h3 class="text-lg font-semibold mb-2">Total Students</h3>
                    <p class="text-3xl font-bold">{{ $totalStudents }}</p>
                </div>

                <!-- Card: Total Mentors -->
                <div class="bg-white shadow-md rounded-xl p-6 text-[#081F5C]">
                    <h3 class="text-lg font-semibold mb-2">Total Mentors</h3>
                    <p class="text-3xl font-bold">{{ $totalMentors }}</p>
                </div>

                <!-- Card: Total Companies -->
                <div class="bg-white shadow-md rounded-xl p-6 text-[#081F5C]">
                    <h3 class="text-lg font-semibold mb-2">Total Companies</h3>
                    <p class="text-3xl font-bold">{{ $totalCompanies }}</p>
                </div>

                <!-- Card: Total Job -->
                <div class="bg-white shadow-md rounded-xl p-6 text-[#081F5C]">
                    <h3 class="text-lg font-semibold mb-2">Total Job Vacancy</h3>
                    <p class="text-3xl font-bold">{{ $totalJob }}</p>
                </div>

                <!-- Card: Total Mentorship -->
                <div class="bg-white shadow-md rounded-xl p-6 text-[#081F5C]">
                    <h3 class="text-lg font-semibold mb-2">Total Mentorship</h3>
                    <p class="text-3xl font-bold">{{ $totalMentorship }}</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
