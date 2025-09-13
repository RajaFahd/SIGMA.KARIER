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
          <div class="flex justify-between items-center mb-6 px-6">
              <div>
                  <h1 class="text-2xl font-bold">Manage Honors</h1>
                  <p class="text-sm text-gray-600 dark:text-gray-300">Overview & manage all honors</p>
              </div>
              <a href="{{ route('admin.honors.create', ['id' => $admin->id_admin]) }}" 
                 class="bg-[#00189D] dark:bg-blue-500 text-white px-4 py-2 w-1/6 rounded-lg text-sm flex items-center gap-2 mb-4">
                  <i class="fas fa-plus"></i> Add Honor
              </a>
          </div>
          <div class="bg-white dark:bg-gray-700 rounded-xl shadow overflow-hidden mx-6">
              <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50 dark:bg-gray-800 text-left">
                      <tr>
                          <th class="w-[5%]  px-4 py-2 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">ID</th>
                          <th class="w-[20%] px-4 py-2 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Mentor</th>
                          <th class="w-[20%] px-4 py-2 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Title</th>
                          <th class="w-[25%] px-4 py-2 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Description</th>
                          <th class="w-[15%] px-4 py-2 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Date Awarded</th>
                          <th class="w-[15%] px-4 py-2 text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                      </tr>
                  </thead>
                  <tbody>
                      @forelse($honors as $honor)
                      <tr>
                          <td class="px-4 py-2">{{ $honor->id_honor }}</td>
                          <td class="px-4 py-2">{{ $honor->mentor->full_name ?? 'N/A' }}</td>
                          <td class="px-4 py-2">{{ $honor->title }}</td>
                          <td class="px-4 py-2">{{ Str::limit($honor->desc, 50) }}</td>
                          <td class="px-4 py-2">
                              {{ \Carbon\Carbon::parse($honor->date_awarded)->format('d-m-Y') }}
                          </td>
                          <td class="px-4 py-2 space-x-2">
                              <a href="{{ route('admin.honors.edit', ['id' => $admin->id_admin, 'id_honor' => $honor->id_honor]) }}" class="text-gray-100 bg-blue-600 hover:bg-blue-900 py-1 px-2 rounded-lg">Edit</a>
                              <form action="{{ route('admin.honors.destroy', ['id' => $admin->id_admin, 'id_honor' => $honor->id_honor]) }}" 
                                    method="POST" class="inline" onsubmit="return confirm('Delete this honor?')">
                                  @csrf
                                  @method('DELETE')
                                  <button class="text-gray-100 bg-red-600 hover:bg-red-90 py-1 px-2 rounded-lg">Delete</button>
                              </form>
                          </td>
                      </tr>
                      @empty
                      <tr>
                          <td colspan="6" class="text-center py-4 text-gray-500 dark:text-gray-300">No honors found.</td>
                      </tr>
                      @endforelse
                  </tbody>
              </table>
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
