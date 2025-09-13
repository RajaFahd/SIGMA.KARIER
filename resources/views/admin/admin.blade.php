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
          <div class="container mx-auto p-6">
              <h1 class="text-2xl font-bold mb-6">Manage Admin</h1>
  
              <!-- Success/Error Messages -->
              @if(session('success'))
                  <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                      {{ session('success') }}
                  </div>
              @endif
              @if(session('error'))
                  <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                      {{ session('error') }}
                  </div>
              @endif
  
              <!-- Admin Table -->
              <div class="bg-white dark:bg-gray-700 shadow-md rounded-lg overflow-hidden">
                  <table class="min-w-full">
                      <thead class="bg-gray-50 dark:bg-gray-800">
                          <tr>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">ID</th>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Full Name</th>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">User ID</th>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                          </tr>
                      </thead>
                      <tbody class="bg-white dark:bg-gray-700 divide-y divide-gray-200">
                          @foreach($admins as $a)
                          <tr>
                              <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-gray-300 text-gray-500">{{ $a->id_admin }}</td>
                              <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-gray-100 font-medium text-gray-900">{{ $a->full_name }}</td>
                              <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-gray-300 text-gray-500">{{ $a->id_user }}</td>
                              <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-gray-300 font-medium">
                                  <form action="{{ route('admin.admin.destroy', ['id' => auth()->user()->admin->id_admin, 'id_admin' => $a->id_admin]) }}" method="POST" class="inline">
                                      @csrf
                                      @method('DELETE')
                                      <button type="submit" 
                                              class="text-red-500 hover:text-red-600 mr-2"
                                              onclick="return confirm('Are you sure you want to delete this admin?')">
                                          Delete
                                      </button>
                                  </form>
                              </td>
                          </tr>
                          @endforeach
                      </tbody>
                  </table>
              </div>
  
              <!-- Pagination -->
              @if($admins->hasPages())
                  <div class="mt-4">
                      {{ $admins->links() }}
                  </div>
              @endif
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
