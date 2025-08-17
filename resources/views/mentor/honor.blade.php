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
    <style>
      body {
        font-family: 'Poppins', sans-serif;
      }
    </style>
    <title>SIGMA-Mentor</title>
</head>
<body class="bg-[#FEFCFF]">
  <div class="flex">
    @include('mentor.template.sidebar')

    <main class="flex-1 p-6 ml-64">
      @include('mentor.template.navbar')
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#081F5C]">Honor</h1>
                <p class="text-sm text-gray-600">Overview all honors</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="w-[20%] px-4 py-2 text-xs font-medium text-gray-500 uppercase">Mentor</th>
                        <th class="w-[20%] px-4 py-2 text-xs font-medium text-gray-500 uppercase">Title</th>
                        <th class="w-[25%] px-4 py-2 text-xs font-medium text-gray-500 uppercase">Description</th>
                        <th class="w-[15%] px-4 py-2 text-xs font-medium text-gray-500 uppercase">Date Awarded</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($honors as $honor)
                    <tr>
                        <td class="px-4 py-2">{{ $honor->mentor->full_name ?? 'N/A' }}</td>
                        <td class="px-4 py-2">{{ $honor->title }}</td>
                        <td class="px-4 py-2">{{ Str::limit($honor->desc, 50) }}</td>
                        <td class="px-4 py-2">
                            {{ \Carbon\Carbon::parse($honor->date_awarded)->format('d-m-Y') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-gray-500">No honors found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
  </div>
</body>
</html>
