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
          <h1 class="text-2xl font-bold">Manage Classes</h1>
          <p class="text-sm text-gray-600 dark:text-gray-300">Overview & manage all classes</p>
        </div>
      </div>

      <!-- Filters -->
      <form method="GET" class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow mb-6 grid grid-cols-1 md:grid-cols-3 gap-4 px-6 mx-6">
        <div>
          <label class="block text-xs font-semibold mb-1">Title</label>
          <input type="text" name="title" value="{{ request('title') }}" placeholder="Search by title" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Price Range</label>
          <div class="flex gap-2">
            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm"/>
            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm"/>
          </div>
        </div>
        <div class="flex items-end gap-2">
          <button type="submit" class="bg-[#00189D] dark:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
            <i class="fa-solid fa-filter"></i> Apply
          </button>
          <a href="{{ route('admin.classes.index', ['id' => $admin->id_admin]) }}" class="bg-gray-200 dark:bg-gray-600 px-4 py-2 rounded-lg text-sm">Reset</a>
          <a href="{{ route('admin.classes.create', ['id' => $admin->id_admin]) }}" 
             class="bg-[#00189D] dark:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2 ml-20">
            <i class="fas fa-plus"></i> Add Class
          </a>        
        </div>
      </form>

      <!-- Classes List -->
      <div class="bg-white dark:bg-gray-700 rounded-xl shadow overflow-hidden mx-6">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-800">
              <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">ID</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Class</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Description</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Price</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              @forelse($classes as $class)
              <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">#{{ $class->id_class }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    @if($class->img)
                    <div class="flex-shrink-0 h-10 w-10 mr-3">
                      <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/'.$class->img) }}" alt="{{ $class->title }}">
                    </div>
                    @endif
                    <div class="text-sm font-medium">{{ $class->title }}</div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-gray-500 dark:text-gray-300 max-w-xs truncate">{{ $class->description }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                  Rp {{ number_format($class->price, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <a href="{{ route('admin.classes.edit', ['id' => $admin->id_admin, 'id_class' => $class->id_class]) }}" 
                     class="text-[#00189D] hover:text-[#0a2c7c] dark:text-blue-500 dark:hover:text-blue-600 mr-3">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <form action="{{ route('admin.classes.destroy', ['id' => $admin->id_admin, 'id_class' => $class->id_class]) }}" 
                        method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700" 
                            onclick="return confirm('Are you sure you want to delete this class?')">
                      <i class="fas fa-trash"></i> Delete
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                  No classes found
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <!-- Pagination -->
      <div class="mt-6">
        {{ $classes->withQueryString()->links() }}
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