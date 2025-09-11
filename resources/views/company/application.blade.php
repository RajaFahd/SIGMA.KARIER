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

      <h1 class="text-2xl font-semibold my-6 px-6 text-center lg:text-left">Applications</h1>

      @forelse($jobListings as $job)
        <div class="mb-8 px-6">
          <h2 class="text-lg font-semibold mb-2">
            {{ $job->title }} ({{ $job->location }})
          </h2>
      
          <!-- ✅ Wrapper tabel -->
          <div class="hidden md:block overflow-x-auto rounded-lg border border-gray-200">
            <table class="min-w-full bg-white text-sm">
              <thead class="bg-[#081F5C] dark:bg-gray-800 text-white">
                <tr>
                  <th class="w-[25%] px-4 py-2 text-left">Student Name</th>
                  <th class="w-[25%] px-4 py-2 text-left">University</th>
                  <th class="w-[15%] px-4 py-2 text-left">Major</th>
                  <th class="w-[10%] px-4 py-2 text-left">Applied At</th>
                  <th class="w-[10%] px-4 py-2 text-left">Status</th>
                  <th class="w-[15%] px-4 py-2 text-left">Action</th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-700">
                @forelse($job->job_application as $application)
                  <tr class="border-t hover:bg-gray-100 dark:hover:bg-gray-600">
                    <td class="px-4 py-2 cursor-pointer" 
                      onclick="window.location='{{ route('companies.showDetail', ['id' => $company->id_company, 'studentId' => $application->student->id_student]) }}'">
                      {{ $application->student->full_name }}
                    </td>
                    <td class="px-4 py-2 cursor-pointer"
                      onclick="window.location='{{ route('companies.showDetail', ['id' => $company->id_company, 'studentId' => $application->student->id_student]) }}'">
                      {{ $application->student->university }}
                    </td>
                    <td class="px-4 py-2 cursor-pointer"
                      onclick="window.location='{{ route('companies.showDetail', ['id' => $company->id_company, 'studentId' => $application->student->id_student]) }}'">
                      {{ $application->student->major }}
                    </td>
                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($application->applied_at)->translatedFormat('d-m-Y') }}</td>
                    <td class="px-4 py-2">
                      <span class="px-3 py-1 rounded-full text-xs font-semibold 
                        {{ $application->status === 'accepted' ? 'bg-green-100 text-green-700' : 
                            ($application->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                        {{ ucfirst($application->status) }}
                      </span>
                    </td>
                    <td class="px-4 py-2 flex gap-2">
                      <form action="{{ route('companies.updateApplication', ['id' => $company->id_company, 'id_application' => $application->id_application]) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="accepted">
                        <button type="submit" class="px-3 py-1 bg-green-500 text-white rounded text-xs hover:bg-green-600">Accept</button>
                      </form>
                      <form action="{{ route('companies.updateApplication', ['id' => $company->id_company, 'id_application' => $application->id_application]) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600">Reject</button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500 dark:text-gray-300">No applications for this job.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
      
          <!-- ✅ Mobile Card Version -->
          <div class="space-y-4 md:hidden">
            @forelse($job->job_application as $application)
              <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4 border dark:border-gray-700">
                <div class="flex justify-between items-center">
                  <h3 class="font-semibold text-gray-800 dark:text-gray-100">{{ $application->student->full_name }}</h3>
                  <span class="px-3 py-1 rounded-full text-xs font-semibold 
                    {{ $application->status === 'accepted' ? 'bg-green-100 text-green-700' : 
                        ($application->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                    {{ ucfirst($application->status) }}
                  </span>
                </div>
                <p class="text-sm text-gray-600 dark:text-gray-200">{{ $application->student->university }} - {{ $application->student->major }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-300 mt-1">Applied: {{ \Carbon\Carbon::parse($application->applied_at)->translatedFormat('d-m-Y') }}</p>
                <a href="{{ route('companies.showDetail', ['id' => $company->id_company, 'studentId' => $application->student->id_student]) }}" class="text-blue-600 dark:text-blue-300 text-xs">Detail-></a>
                <div class="flex gap-2 mt-3">
                  <form action="{{ route('companies.updateApplication', ['id' => $company->id_company, 'id_application' => $application->id_application]) }}" method="POST">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="accepted">
                    <button type="submit" class="px-3 py-1 bg-green-500 text-white rounded text-xs hover:bg-green-600">Accept</button>
                  </form>
                  <form action="{{ route('companies.updateApplication', ['id' => $company->id_company, 'id_application' => $application->id_application]) }}" method="POST">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600">Reject</button>
                  </form>
                </div>
              </div>
            @empty
              <p class="text-gray-500 text-sm">No applications for this job.</p>
            @endforelse
          </div>
        </div>
      @empty
        <p class="text-gray-500 text-sm text-center">No job listings found for this company.</p>
      @endforelse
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