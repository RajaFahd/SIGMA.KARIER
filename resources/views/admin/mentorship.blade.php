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
          <h1 class="text-2xl font-bold">Manage Mentorships</h1>
          <p class="text-sm text-gray-600 dark:text-gray-300">Overview & filter mentorship sessions</p>
        </div>
      </div>

      <!-- Filters -->
      <form method="GET" class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow mb-6 grid grid-cols-1 md:grid-cols-4 gap-4 px-6 mx-6">
        <div>
          <label class="block text-xs font-semibold mb-1">Topic</label>
          <input type="text" name="topic" value="{{ request('topic') }}" placeholder="Search by topic" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Date Range</label>
          <input type="date" name="date" value="{{ request('date') }}" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Status</label>
          <select name="status" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm">
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="">All Status</option>
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="canceled" {{ request('status') === 'canceled' ? 'selected' : '' }}>Canceled</option>
          </select>
        </div>
        <div class="flex items-end gap-2">
          <button type="submit" class="bg-[#00189D] dark:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
            <i class="fa-solid fa-filter"></i> Apply
          </button>
          <a href="{{ route('admin.mentorships.index', ['id' => $admin->id_admin]) }}" class="bg-gray-200 dark:bg-gray-600 px-4 py-2 rounded-lg text-sm">Reset</a>
        </div>
      </form>

      <!-- Mentorship Sessions -->
      <div class="bg-white dark:bg-gray-700 rounded-xl shadow overflow-hidden mx-6">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-800">
              <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">ID</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Topic</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date & Time</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Price</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-700 divide-y divide-gray-200">
              @forelse($mentorships as $mentorship)
              <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">#{{ $mentorship->id_mentorship }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium">{{ $mentorship->topic }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900 dark:text-gray-100">
                    {{ \Carbon\Carbon::parse($mentorship->date)->format('d M Y') }}
                  </div>
                  <div class="text-sm text-gray-500 dark:text-gray-300">
                    {{ \Carbon\Carbon::parse($mentorship->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($mentorship->end_time)->format('H:i') }}
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                  Rp {{ number_format($mentorship->price, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <form action="{{ route('admin.mentorships.toggleStatus', ['id' => $admin->id_admin, 'id_mentorship' => $mentorship->id_mentorship]) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="text-xs px-3 py-1 rounded-full font-semibold 
                      {{ $mentorship->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                      {{ $mentorship->status === 'ongoing' ? 'bg-blue-100 text-blue-800' : '' }}
                      {{ $mentorship->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                      {{ $mentorship->status === 'canceled' ? 'bg-red-100 text-red-800' : '' }}">
                      {{ ucfirst($mentorship->status) }}
                    </button>
                  </form>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <a href="{{ route('admin.mentorships.show', ['id' => $admin->id_admin, 'id_mentorship' => $mentorship->id_mentorship]) }}" class="text-[#00189D] hover:text-[#0a2c7c] dark:text-blue-500 dark:hover:text-blue-600 mr-3">
                    <i class="fas fa-eye"></i> View
                  </a>
                  <form action="{{ route('admin.mentorships.destroy', ['id' => $admin->id_admin, 'id_mentorship' => $mentorship->id_mentorship]) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this mentorship?')">
                      <i class="fas fa-trash"></i> Delete
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                  No mentorship sessions found
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <!-- Pagination -->
      <div class="mt-6">
        {{ $mentorships->withQueryString()->links() }}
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