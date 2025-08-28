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
            <div class="max-w-4xl mx-auto my-6 px-6">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-lg lg:text-2xl font-bold text-gray-800">Edit Vacancy</h1>
                        <p class="text-gray-600 text-sm lg:text-lg">Update the job posting details</p>
                    </div>
                    <a href="{{ route('companies.showVacancy', $company->id_company) }}" 
                       class="text-gray-600 hover:text-gray-900">
                        ←Back
                    </a>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <form action="{{ route('companies.updateVacancy', [$company->id_company, $job->id_job]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-6">
                            <!-- Title -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700">Job Title<span class="text-red-600">*</span></label>
                                <input type="text" name="title" id="title" value="{{ old('title', $job->title) }}" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <!-- Description -->
                            <div>
                                <label for="desc" class="block text-sm font-medium text-gray-700">Description<span class="text-red-600">*</span></label>
                                <textarea name="desc" id="desc" rows="4" required
                                          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('desc', $job->desc) }}</textarea>
                            </div>

                            <!-- Requirements -->
                            <div>
                                <label for="requirement" class="block text-sm font-medium text-gray-700">Requirements<span class="text-red-600">*</span></label>
                                <textarea name="requirement" id="requirement" rows="4" required
                                          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('requirement', $job->requirement) }}</textarea>
                            </div>

                            <!-- Location -->
                            <div>
                                <label for="location" class="block text-sm font-medium text-gray-700">Location<span class="text-red-600">*</span></label>
                                <input type="text" name="location" id="location" value="{{ old('location', $job->location) }}" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <!-- Work Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Work Type<span class="text-red-600">*</span></label>
                                <div class="mt-1 grid grid-cols-3 gap-3">
                                    @foreach(['remote', 'onsite', 'hybrid'] as $type)
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="type_work" value="{{ $type }}" 
                                               {{ old('type_work', $job->type_work) === $type ? 'checked' : '' }} required
                                               class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700">{{ ucfirst($type) }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Paid Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Payment Type<span class="text-red-600">*</span></label>
                                <div class="mt-1 grid grid-cols-2 gap-3">
                                    @foreach(['paid', 'unpaid'] as $type)
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="type_paid" value="{{ $type }}" 
                                               {{ old('type_paid', $job->type_paid) === $type ? 'checked' : '' }} required
                                               class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700">{{ ucfirst($type) }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Quota -->
                            <div>
                                <label for="quota" class="block text-sm font-medium text-gray-700">Quota (optional)</label>
                                <input type="number" name="quota" id="quota" min="1" value="{{ old('quota', $job->quota) }}"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <!-- Deadline -->
                            <div>
                                <label for="deadline" class="block text-sm font-medium text-gray-700">Deadline<span class="text-red-600">*</span></label>
                                <input type="date" name="deadline" id="deadline" 
                                       value="{{ old('deadline', \Carbon\Carbon::parse($job->deadline)->format('Y-m-d')) }}" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" 
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                    Update Vacancy
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>