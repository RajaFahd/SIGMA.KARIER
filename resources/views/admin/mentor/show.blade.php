<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SIGMA-Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="icon" href="{{ asset('logo/logo_s.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class', // aktifkan dark mode berbasis class
      }
    </script>
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
  <div class="flex">
    @include('admin.template.sidebar')

    <main class="flex-1 p-6 ml-0 lg:ml-64">
      <div class="flex justify-between items-start mb-6 px-6">
        <div>
          <h1 class="text-2xl font-bold">Mentor Detail</h1>
          <p class="text-sm text-gray-600 dark:text-gray-300">Informasi lengkap tentang mentor</p>
        </div>
        <div class="flex flex-col md:flex-row gap-2 relative z-50 text-right">
          <a href="{{ route('admin.mentors.index', ['id' => $admin->id_admin]) }}" class="text-xs lg:text-sm px-4 py-2 bg-gray-600 rounded-md hover:bg-gray-700 text-[#FEFCFF]">← Back</a>
          <form action="{{ route('admin.mentors.destroy', ['id' => $admin->id_admin, 'id_mentor' => $mentor->id_mentor]) }}" method="POST" onsubmit="return confirm('Hapus mentor ini?')" class="inline">
            @csrf
            @method('DELETE')
            <button class="text-xs lg:text-sm px-4 py-2 bg-red-500 rounded-md hover:bg-red-600 text-[#FEFCFF]">Delete</button>
          </form>
          <form action="{{ route('admin.mentors.toggleStatus', ['id' => $admin->id_admin, 'id_mentor' => $mentor->id_mentor]) }}" method="POST" onsubmit="return confirm('Ubah status mentor?')" class="inline">
            @csrf
            @method('PATCH')
            <button class="text-xs lg:text-sm px-4 py-2 rounded-full 
              {{ $mentor->status === 'verified' ? 'bg-green-600 text-white' : 'bg-yellow-500 text-white' }}">
              {{ ucfirst($mentor->status) }}
            </button>
          </form>
        </div>
      </div>

      <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 grid grid-cols-1 md:grid-cols-3 gap-6 px-6">
        <!-- Photo -->
        <div class="flex flex-col items-center">
          <div class="w-40 h-40 rounded-full overflow-hidden mb-4 bg-gray-100">
            @if($mentor->img)
              <img src="{{ asset('storage/'.$mentor->img) }}" alt="{{ $mentor->full_name }}" class="w-full h-full object-cover">
            @else
              <div class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
            @endif
          </div>
          <p class="font-semibold text-lg">{{ $mentor->full_name }}</p>
          <p class="text-sm text-gray-500 dark:text-gray-300">Mentor ID: {{ $mentor->id_mentor }}</p>
          <p class="text-sm text-gray-500 dark:text-gray-300">User ID: {{ $mentor->id_user }}</p>
        </div>

        <!-- Details -->
        <div class="md:col-span-2 space-y-4">
          <div class="grid grid-cols-2 gap-6">
            <div>
              <p class="text-xs font-bold text-gray-600 dark:text-gray-300 mb-1">Full Name</p>
              <p class="text-sm">{{ $mentor->full_name }}</p>
            </div>
            <div>
              <p class="text-xs font-bold text-gray-600 dark:text-gray-300 mb-1">Expertise</p>
              <p class="text-sm">{{ $mentor->expertise }}</p>
            </div>
          </div>

          <div>
            <p class="text-xs font-bold text-gray-600 dark:text-gray-300 mb-1">Bio</p>
            <p class="text-sm">{{ $mentor->bio }}</p>
          </div>

          <div class="grid grid-cols-2 gap-6">
            <div>
              <p class="text-xs font-bold text-gray-600 dark:text-gray-300 mb-1">Phone</p>
              <p class="text-sm">(+62){{ $mentor->phone }}</p>
            </div>
            <div>
              <p class="text-xs font-bold text-gray-600 dark:text-gray-300 mb-1">Status</p>
              <p class="text-sm">
                <span class="px-2 py-1 rounded {{ $mentor->status === 'verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                  {{ ucfirst($mentor->status) }}
                </span>
              </p>
            </div>
          </div>

          <div>
            <p class="text-xs font-bold text-gray-600 dark:text-gray-300 mb-1">Email</p>
            <p class="text-sm">{{ $mentor->user->email ?? '-' }}</p>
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