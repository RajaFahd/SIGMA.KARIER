<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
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
    <title>SIGMA-Admin</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
  <div class="flex">
    @include('admin.template.sidebar')

    <main class="flex-1 pb-6 ml-0 lg:ml-64">
      <div class="p-6">
          <div class="flex justify-between items-center mb-6">
              <div>
                  <h1 class="text-2xl font-bold">Job Detail</h1>
                  <p class="text-sm text-gray-600 dark:text-gray-300">ID: {{ $job->id_job }}</p>
              </div>
              <div class="flex gap-2 relative z-50">
                  <a href="{{ route('admin.jobs.index', ['id' => $admin->id_admin]) }}" class="text-sm px-4 py-2 bg-gray-600 rounded-md hover:bg-gray-700 text-[#FEFCFF]">← Back</a>
                  <form action="{{ route('admin.jobs.destroy', ['id' => $admin->id_admin, 'id_job' => $job->id_job]) }}" method="POST" onsubmit="return confirm('Hapus job listing ini?')">
                      @csrf
                      @method('DELETE')
                      <button class="text-sm px-4 py-2 bg-red-500 rounded-md hover:bg-red-600 text-[#FEFCFF]">Delete</button>
                  </form>
              </div>
          </div>
          
          <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 grid grid-cols-1 md:grid-cols-2 gap-6 relative z-50">
              <div class="space-y-2 text-sm">
                  <p><strong>Title:</strong> {{ $job->title }}</p>
                  <p><strong>Company:</strong> {{ $job->company->name ?? '-' }}</p>
                  <p><strong>Created By (Admin):</strong> {{ $job->admin->full_name ?? '-' }}</p>
                  <p><strong>Location:</strong> {{ $job->location }}</p>
                  <p><strong>Work Type:</strong> {{ ucfirst($job->type_work) }}</p>
                  <p><strong>Paid Type:</strong> {{ ucfirst($job->type_paid) }}</p>
                  <p><strong>Quota:</strong> {{ $job->quota ?? '-' }}</p>
                  <p><strong>Deadline:</strong> {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y H:i') }}</p>
                  <p><strong>Status:</strong> 
                      <span class="px-2 py-1 rounded 
                          {{ $job->status === 'verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                          {{ ucfirst($job->status) }}
                      </span>
                  </p>
                  <p><strong>Created At:</strong> {{ \Carbon\Carbon::parse($job->created_at)->format('d M Y H:i') }}</p>
              </div>
          
              <div class="space-y-4 text-sm">
                  <div>
                      <h2 class="font-semibold mb-2">Description</h2>
                      <p class="text-gray-800 dark:text-gray-300 whitespace-pre-line">{!! $job->desc !!}</p>
                  </div>
          
                  <div>
                      <h2 class="font-semibold mb-2">Requirements</h2>
                      <p class="text-gray-800 dark:text-gray-300 whitespace-pre-line">{{ $job->requirement }}</p>
                  </div>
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