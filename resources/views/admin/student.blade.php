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
          <h1 class="text-2xl font-bold text-[#081F5C]">Manage Students</h1>
          <p class="text-sm text-gray-600">Overview & filter student data</p>
        </div>
      </div>
      <!-- Filters / Search -->
      <form method="GET" class="bg-white p-4 rounded-xl shadow mb-6 grid grid-cols-1 md:grid-cols-5 gap-4 px-6 mx-6">
        <div>
          <label class="block text-xs font-semibold mb-1">Search (Name / ID)</label>
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." class="w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">University</label>
          <input type="text" name="university" value="{{ request('university') }}" placeholder="University" class="w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Major</label>
          <input type="text" name="major" value="{{ request('major') }}" placeholder="Major" class="w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Gender</label>
          <select name="gender" class="w-full border rounded-lg px-3 py-2 text-sm">
            <option value="">All</option>
            <option value="male" {{ request('gender')==='male'? 'selected':'' }}>Male</option>
            <option value="female" {{ request('gender')==='female'? 'selected':'' }}>Female</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Membership</label>
          <select name="membership" class="w-full border rounded-lg px-3 py-2 text-sm">
            <option value="">All</option>
            <option value="1" {{ request('membership')==='1'? 'selected':'' }}>Member</option>
            <option value="0" {{ request('membership')==='0'? 'selected':'' }}>Non-member</option>
          </select>
        </div>

        <div class="md:col-span-5 flex gap-2 mt-2">
          <button type="submit" class="bg-[#00189D] text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
            <i class="fa-solid fa-filter"></i> Apply
          </button>
          <a href="{{ route('admin.students.index', ['id' => $admin->id_admin]) }}" class="bg-gray-200 text-[#081F5C] px-4 py-2 rounded-lg text-sm">Reset</a>
        </div>
      </form>

      <!-- Cards Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 px-6">
        @forelse($students as $student)
          <div class="bg-white rounded-xl shadow-md p-5 flex flex-col">
            <div class="flex justify-between items-start mb-3">
              <div class="flex items-center gap-3">
                <div class="w-14 h-14 rounded-full overflow-hidden bg-gray-100 flex-shrink-0">
                  @if($student->img)
                    <img src="{{ asset('storage/'.$student->img) }}" alt="{{ $student->full_name }}" class="w-full h-full object-cover">
                  @else
                    <div class="w-full h-full flex items-center justify-center text-xs text-gray-400">No Image</div>
                  @endif
                </div>
                <div>
                  <p class="font-bold text-[#081F5C]">{{ $student->full_name }}</p>
                  <p class="text-xs text-gray-500">ID: {{ $student->id_student }}</p>
                  <p class="text-xs text-gray-500">User ID: {{ $student->id_user }}</p>
                </div>
              </div>
              <div>
                <form action="{{ route('admin.students.toggleMembership', ['id' => $admin->id_admin, 'id_student' => $student->id_student]) }}" method="POST"
                      onsubmit="return confirm('Apakah kamu yakin ingin mengganti status membership student ini?')">
                  @csrf
                  @method('PATCH')
                  <button type="submit"
                    class="text-xs px-3 py-1 rounded-full font-semibold
                      {{ $student->membership ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $student->membership ? 'Member' : 'Non-member' }}
                  </button>
                </form>
              </div>
            </div>

            <div class="text-sm text-[#081F5C] mb-2 space-y-1">
              <p><strong>University:</strong> {{ $student->university }}</p>
              <p><strong>Major:</strong> {{ $student->major }}</p>
              <p><strong>Experience:</strong> {{ \Illuminate\Support\Str::limit($student->experience, 60) }}</p>
              <p><strong>Phone:</strong> {{ $student->phone }}</p>
              <p><strong>Gender:</strong> {{ ucfirst($student->gender) }}</p>
            </div>

            <div class="mt-auto flex justify-between items-center">
              <a href="{{ route('admin.students.show', ['id' => $admin->id_admin, 'id_student' => $student->id_student]) }}" class="text-sm text-[#00189D] font-semibold hover:underline">Detail</a>
              <form action="{{ route('admin.students.destroy', ['id' => $admin->id_admin, 'id_student' => $student->id_student]) }}" method="POST" onsubmit="return confirm('Hapus student ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs bg-red-100 px-3 py-1 rounded-md">Delete</button>
              </form>
            </div>
          </div>
        @empty
          <div class="col-span-full text-center text-gray-500">
            Tidak ada student sesuai filter.
          </div>
        @endforelse
      </div>

      <!-- Pagination -->
      <div class="mt-6">
        {{ $students->withQueryString()->links() }}
      </div>
    </main>
  </div>
</body>
</html>
