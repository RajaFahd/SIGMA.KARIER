<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo/logo_s.png') }}" type="image/png">
    <style>
      body {
        font-family: 'Poppins', sans-serif;
      }
    </style>
    <title>SIGMA-Admin</title>
</head>
<body class="bg-[#FEFCFF]">
  <div class="flex">
    @include('admin.template.sidebar')

    <main class="flex-1 pb-6 ml-0 lg:ml-64">
      @include('admin.template.navbar')
      <div class="flex justify-between px-6">
        <div class="mb-6">
          <h1 class="text-2xl font-bold text-[#081F5C]">Manage Mentors</h1>
          <p class="text-sm text-gray-600">Overview & filter mentor data</p>
        </div>
      </div>
      <!-- Filters -->
      <form method="GET" class="bg-white p-4 rounded-xl shadow mb-6 grid grid-cols-1 md:grid-cols-4 gap-4 px-6 mx-6">
        <div>
          <label class="block text-xs font-semibold mb-1">Full Name</label>
          <input type="text" name="full_name" value="{{ request('full_name') }}" placeholder="Full name" class="w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Expertise</label>
          <input type="text" name="expertise" value="{{ request('expertise') }}" placeholder="Expertise" class="w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Status</label>
          <select name="status" class="w-full border rounded-lg px-3 py-2 text-sm">
            <option value="">All</option>
            <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
          </select>
        </div>
        <div class="flex items-end gap-2">
          <button type="submit" class="bg-[#00189D] text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
            <i class="fa-solid fa-filter"></i> Apply
          </button>
          <a href="{{ route('admin.mentors.index', ['id' => $admin->id_admin]) }}" class="bg-gray-200 text-[#081F5C] px-4 py-2 rounded-lg text-sm">Reset</a>
        </div>
      </form>

      <!-- Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 px-6">
        @forelse($mentors as $mentor)
          <div class="bg-white rounded-xl shadow-md p-5 flex flex-col">
            <div class="flex justify-between items-start mb-3">
              <div class="flex items-center gap-3">
                <div class="w-14 h-14 rounded-full overflow-hidden bg-gray-100 flex-shrink-0">
                  @if($mentor->img)
                    <img src="{{ asset('storage/'.$mentor->img) }}" alt="{{ $mentor->full_name }}" class="w-full h-full object-cover">
                  @else
                    <div class="w-full h-full flex items-center justify-center text-xs text-gray-400">No Image</div>
                  @endif
                </div>
                <div>
                  <p class="font-bold text-[#081F5C]">{{ $mentor->full_name }}</p>
                  <p class="text-xs text-gray-500">Mentor ID: {{ $mentor->id_mentor }}</p>
                  <p class="text-xs text-gray-500">User ID: {{ $mentor->id_user }}</p>
                </div>
              </div>
              <div>
                <form action="{{ route('admin.mentors.toggleStatus', ['id' => $admin->id_admin, 'id_mentor' => $mentor->id_mentor]) }}" method="POST" onsubmit="return confirm('Apakah yakin ingin mengganti status mentor ini?')">
                  @csrf
                  @method('PATCH')
                  <button type="submit"
                    class="text-xs px-3 py-1 rounded-full font-semibold
                      {{ $mentor->status === 'verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ ucfirst($mentor->status) }}
                  </button>
                </form>
              </div>
            </div>

            <div class="text-sm text-[#081F5C] mb-2 space-y-1">
              <p><strong>Expertise:</strong> {{ $mentor->expertise }}</p>
              <p><strong>Phone:</strong> {{ $mentor->phone }}</p>
            </div>

            <div class="mt-auto flex justify-between items-center">
              <a href="{{ route('admin.mentors.show', ['id' => $admin->id_admin, 'id_mentor' => $mentor->id_mentor]) }}" class="text-sm text-[#00189D] font-semibold hover:underline">Detail</a>
              <form action="{{ route('admin.mentors.destroy', ['id' => $admin->id_admin, 'id_mentor' => $mentor->id_mentor]) }}" method="POST" onsubmit="return confirm('Hapus mentor ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs bg-red-100 px-3 py-1 rounded-md">Delete</button>
              </form>
            </div>
          </div>
        @empty
          <div class="col-span-full text-center text-gray-500">
            Tidak ada mentor sesuai filter.
          </div>
        @endforelse
      </div>

      <!-- Pagination -->
      <div class="mt-6">
        {{ $mentors->withQueryString()->links() }}
      </div>
    </main>
  </div>
</body>
</html>