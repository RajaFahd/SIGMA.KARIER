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
    <title>SIGMA-Company</title>
</head>
<body class="bg-[#FEFCFF]">
    <div class="flex">
        @include('company.template.sidebar')
        
        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            @include('company.template.navbar')
            
            <div class="flex justify-between items-center my-6 px-6">
                <div>
                    <h1 class="text-lg lg:text-2xl font-bold text-gray-800">Manage Vacancies</h1>
                    <p class="text-gray-600 text-sm lg:text-base">List of your job postings</p>
                </div>
                <a href="{{ route('companies.createVacancy', $company->id_company) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-xs lg:text-lg text-white px-4 py-2 rounded-lg">
                    + Create New
                </a>
            </div>

            @if(session('success'))
                <div id="success-alert" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 absolute z-50">
                    {{ session('success') }}
                </div>

                <script>
                    setTimeout(function() {
                        let alertBox = document.getElementById('success-alert');
                        if (alertBox) {
                            alertBox.style.transition = "opacity 0.5s ease";
                            alertBox.style.opacity = "0";
                            setTimeout(() => alertBox.remove(), 500); // hapus dari DOM setelah fade out
                        }
                    }, 3000); // 3 detik
                </script>
            @endif

            <div class="bg-white rounded-lg shadow overflow-hidden px-4 sm:px-6 py-4">
                <!-- Table for Desktop -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deadline</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($jobListings as $job)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $job->title }}</div>
                                    <div class="text-sm text-gray-500">{{ Str::limit($job->desc, 50) }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        {{ $job->type_work === 'remote' ? 'bg-blue-100 text-blue-800' : 
                                           ($job->type_work === 'hybrid' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800') }}">
                                        {{ ucfirst($job->type_work) }}
                                    </span>
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        {{ $job->type_paid === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($job->type_paid) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $job->location }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($job->deadline)->format('M d, Y') }}
                                    @if(\Carbon\Carbon::parse($job->deadline)->isPast())
                                        <span class="text-red-500 text-xs">(Expired)</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        {{ $job->status === 'verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($job->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium">
                                    <a href="{{ route('companies.editVacancy', [$company->id_company, $job->id_job]) }}" 
                                       class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                    <form action="{{ route('companies.destroyVacancy', [$company->id_company, $job->id_job]) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" 
                                                onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    No vacancies found. 
                                    <a href="{{ route('companies.createVacancy', $company->id_company) }}" class="text-blue-600">Create one</a>.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Cards for Mobile -->
                <div class="block md:hidden space-y-4">
                    @forelse($jobListings as $job)
                    <div class="border border-gray-200 rounded-lg p-4 shadow-sm">
                        <h3 class="font-semibold text-lg text-gray-800">{{ $job->title }}</h3>
                        <p class="text-sm text-gray-500 mb-2">{{ Str::limit($job->desc, 80) }}</p>

                        <div class="flex flex-wrap gap-2 mb-2">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $job->type_work === 'remote' ? 'bg-blue-100 text-blue-800' : 
                                   ($job->type_work === 'hybrid' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800') }}">
                                {{ ucfirst($job->type_work) }}
                            </span>
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $job->type_paid === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($job->type_paid) }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-600"><i class="fa-solid fa-location-dot mr-1"></i> {{ $job->location }}</p>
                        <p class="text-sm text-gray-600">
                            <i class="fa-regular fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($job->deadline)->format('M d, Y') }}
                            @if(\Carbon\Carbon::parse($job->deadline)->isPast())
                                <span class="text-red-500 text-xs">(Expired)</span>
                            @endif
                        </p>

                        <p class="mt-2">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $job->status === 'verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($job->status) }}
                            </span>
                        </p>

                        <div class="mt-3 flex gap-3">
                            <a href="{{ route('companies.editVacancy', [$company->id_company, $job->id_job]) }}" 
                               class="text-indigo-600 hover:text-indigo-900 text-sm font-medium mt-1">Edit</a>
                            <form action="{{ route('companies.destroyVacancy', [$company->id_company, $job->id_job]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium mt-1"
                                        onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-gray-500">
                        No vacancies found. 
                        <a href="{{ route('companies.createVacancy', $company->id_company) }}" class="text-blue-600">Create one</a>.
                    </p>
                    @endforelse
                </div>
            </div>
        </main>
    </div>
</body>
</html>