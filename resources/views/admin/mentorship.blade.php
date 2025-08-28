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
          <h1 class="text-2xl font-bold text-[#081F5C]">Manage Mentorships</h1>
          <p class="text-sm text-gray-600">Overview & filter mentorship sessions</p>
        </div>
      </div>

      <!-- Filters -->
      <form method="GET" class="bg-white p-4 rounded-xl shadow mb-6 grid grid-cols-1 md:grid-cols-4 gap-4 px-6 mx-6">
        <div>
          <label class="block text-xs font-semibold mb-1">Topic</label>
          <input type="text" name="topic" value="{{ request('topic') }}" placeholder="Search by topic" class="w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Date Range</label>
          <input type="date" name="date" value="{{ request('date') }}" class="w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Status</label>
          <select name="status" class="w-full border rounded-lg px-3 py-2 text-sm">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="canceled" {{ request('status') === 'canceled' ? 'selected' : '' }}>Canceled</option>
          </select>
        </div>
        <div class="flex items-end gap-2">
          <button type="submit" class="bg-[#00189D] text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
            <i class="fa-solid fa-filter"></i> Apply
          </button>
          <a href="{{ route('admin.mentorships.index', ['id' => $admin->id_admin]) }}" class="bg-gray-200 text-[#081F5C] px-4 py-2 rounded-lg text-sm">Reset</a>
        </div>
      </form>

      <!-- Mentorship Sessions -->
      <div class="bg-white rounded-xl shadow overflow-hidden mx-6">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Topic</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              @forelse($mentorships as $mentorship)
              <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">#{{ $mentorship->id_mentorship }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-[#081F5C]">{{ $mentorship->topic }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">
                    {{ \Carbon\Carbon::parse($mentorship->date)->format('d M Y') }}
                  </div>
                  <div class="text-sm text-gray-500">
                    {{ \Carbon\Carbon::parse($mentorship->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($mentorship->end_time)->format('H:i') }}
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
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
                  <a href="{{ route('admin.mentorships.show', ['id' => $admin->id_admin, 'id_mentorship' => $mentorship->id_mentorship]) }}" class="text-[#00189D] hover:text-[#0a2c7c] mr-3">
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
</body>
</html>