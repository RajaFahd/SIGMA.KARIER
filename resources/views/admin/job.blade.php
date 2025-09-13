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
    <title>SIGMA-Admin</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
  <div class="flex">
    @include('admin.template.sidebar')

    <main class="flex-1 pb-6 ml-0 lg:ml-64">
      @include('admin.template.navbar')
      <div class="flex justify-between px-6">
        <div class="mb-6">
          <h1 class="text-2xl font-bold">Manage Job Listings</h1>
          <p class="text-sm text-gray-600 dark:text-gray-300">Filter & control job postings</p>
        </div>
      </div>

      <!-- Filters -->
      <form method="GET" class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow mb-6 grid grid-cols-1 md:grid-cols-6 gap-4 px-6 mx-6">
        <div>
          <label class="block text-xs font-semibold mb-1">Title</label>
          <input type="text" name="title" value="{{ request('title') }}" placeholder="Job title" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Location</label>
          <input type="text" name="location" value="{{ request('location') }}" placeholder="Location" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Type Work</label>
          <select name="type_work" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm">
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="">All</option>
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="remote" {{ request('type_work')==='remote'? 'selected':'' }}>Remote</option>
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="onsite" {{ request('type_work')==='onsite'? 'selected':'' }}>Onsite</option>
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="hybrid" {{ request('type_work')==='hybrid'? 'selected':'' }}>Hybrid</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Type Paid</label>
          <select name="type_paid" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm">
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="">All</option>
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="paid" {{ request('type_paid')==='paid'? 'selected':'' }}>Paid</option>
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="unpaid" {{ request('type_paid')==='unpaid'? 'selected':'' }}>Unpaid</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Quota</label>
          <input type="number" name="quota" value="{{ request('quota') }}" placeholder="Quota" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm" min="0"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Status / Deadline</label>
          <div class="flex gap-2">
            <select name="status" class="bg-transparent w-1/2 border rounded-lg px-3 py-2 text-sm">
              <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="">Status</option>
              <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="verified" {{ request('status')==='verified'? 'selected':'' }}>Verified</option>
              <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="pending" {{ request('status')==='pending'? 'selected':'' }}>Pending</option>
            </select>
            <input type="date" name="deadline" value="{{ request('deadline') }}" class="bg-transparent w-1/2 border rounded-lg px-3 py-2 text-sm"/>
          </div>
        </div>
        <div class="md:col-span-6 flex gap-2 mt-2">
          <button type="submit" class="bg-[#00189D] dark:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
            <i class="fa-solid fa-filter"></i> Apply
          </button>
          <a href="{{ route('admin.jobs.index', ['id' => $admin->id_admin]) }}" class="bg-gray-200 dark:bg-gray-600 px-4 py-2 rounded-lg text-sm">Reset</a>
        </div>
      </form>

      <!-- Job Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 px-6">
        @forelse($jobs as $job)
          <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-5 flex flex-col">
            <div class="flex justify-between mb-3">
              <div>
                <p class="font-bold">{{ $job->title }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-300">Job ID: {{ $job->id_job }} | Company: {{ $job->id_company }}</p>
              </div>
              <div class="flex gap-2">
                <form action="{{ route('admin.jobs.toggleStatus', ['id' => $admin->id_admin, 'id_job' => $job->id_job]) }}" method="POST" onsubmit="return confirm('Ubah status job?')">
                  @csrf
                  @method('PATCH')
                  <button class="text-xs px-3 py-1 rounded-full font-semibold {{ $job->status === 'verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ ucfirst($job->status) }}
                  </button>
                </form>
              </div>
            </div>
            <div class="text-sm space-y-1 mb-3">
              <p><strong>Location:</strong> {{ $job->location }}</p>
              <p><strong>Work:</strong> {{ ucfirst($job->type_work) }}</p>
              <p><strong>Paid:</strong> {{ ucfirst($job->type_paid) }}</p>
              <p><strong>Quota:</strong> {{ $job->quota ?? '-' }}</p>
              <p><strong>Deadline:</strong> {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y H:i') }}</p>
            </div>
            <div class="mt-auto flex justify-between items-center">
              <a href="{{ route('admin.jobs.show', ['id' => $admin->id_admin, 'id_job' => $job->id_job]) }}" class="text-sm text-[#00189D] dark:text-blue-500 font-semibold hover:underline">Detail</a>
              <form action="{{ route('admin.jobs.destroy', ['id' => $admin->id_admin, 'id_job' => $job->id_job]) }}" method="POST" onsubmit="return confirm('Hapus job listing ini?')">
                @csrf
                @method('DELETE')
                <button class="text-xs bg-red-500 text-[#FEFCFF] px-3 py-1 rounded-md">Delete</button>
              </form>
            </div>
          </div>
        @empty
          <div class="col-span-full text-center text-gray-500">Tidak ada job sesuai filter.</div>
        @endforelse
      </div>

      <!-- Pagination -->
      <div class="mt-6">
        {{ $jobs->withQueryString()->links() }}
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