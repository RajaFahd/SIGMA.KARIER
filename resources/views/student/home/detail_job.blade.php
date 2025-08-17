<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
  <title>SIGMA-Admin</title>
</head>
<body class="bg-[#FEFCFF]">
  <div class="flex">
    @include('student.template.sidebar')

    <main class="flex-1 p-6 ml-64" x-data="{ 
      showAlert: {{ session('success') ? 'true' : 'false' }},
      showWarning: {{ $hasApplied ? 'true' : 'false' }}
    }">
      <div class="p-6 space-y-6">

        {{-- Success Alert --}}
        <div x-data="{ 
            showAlert: {{ session('success') ? 'true' : 'false' }},
            init() {
                if (this.showAlert) {
                    setTimeout(() => {
                        this.showAlert = false;
                    }, 3000);
                }
            }
        }" 
        x-show="showAlert"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform translate-y-2"
        class="fixed top-4 right-4 z-50 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg w-full max-w-xs"
        >
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <strong class="font-semibold">Berhasil!</strong>
                    <span class="block sm:inline">Anda berhasil apply magang.</span>
                </div>
                <button @click="showAlert = false" class="ml-4 text-green-500 hover:text-green-700">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        </div>
        
        {{-- Warning Alert --}}
        <div x-data="{ 
            showWarning: {{ $hasApplied ? 'true' : 'false' }},
            init() {
                if (this.showWarning) {
                    setTimeout(() => {
                        this.showWarning = false;
                    }, 3000);
                }
            }
        }" 
        x-show="showWarning"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform translate-y-2"
        class="fixed top-4 right-4 z-50 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg shadow-lg w-full max-w-xs"
        >
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <strong class="font-semibold">Perhatian!</strong>
                    <span class="block sm:inline">Anda sudah melakukan apply untuk pekerjaan ini.</span>
                </div>
                <button @click="showWarning = false" class="ml-4 text-yellow-500 hover:text-yellow-700">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Header --}}
        <div class="flex justify-between items-center">
          <div>
            <h1 class="text-3xl font-semibold text-[#081F5C]">Job Detail</h1>
            <p class="text-sm text-gray-600">ID: {{ $job->id_job }}</p>
          </div>
          <a href="{{ route('students.showHome', ['id'=>$student->id_student]) }}" class="text-sm px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">← Back</a>
        </div>

        {{-- Detail Card --}}
        <div class="bg-white rounded-xl shadow-md p-6 grid grid-cols-1 md:grid-cols-2 gap-6 text-[#081F5C]">
          <div class="space-y-4 text-sm leading-relaxed">
            <p><span class="font-semibold">Title:</span> {{ $job->title }}</p>
            <p><span class="font-semibold">Company:</span> {{ $job->company->name ?? '-' }}</p>
            <p><span class="font-semibold">Location:</span> {{ $job->location }}</p>
            <p><span class="font-semibold">Work Type:</span> {{ ucfirst($job->type_work) }}</p>
            <p><span class="font-semibold">Paid Type:</span> {{ ucfirst($job->type_paid) }}</p>
            <p><span class="font-semibold">Quota:</span> {{ $job->quota ?? '-' }}</p>
            <p><span class="font-semibold">Deadline:</span> {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y H:i') }}</p>
            <p><span class="font-semibold">Created At:</span> {{ \Carbon\Carbon::parse($job->created_at)->format('d M Y H:i') }}</p>
          </div>

          <div class="space-y-6 text-sm leading-relaxed">
            <div>
              <h2 class="text-lg font-semibold mb-1">Description</h2>
              <p class="text-gray-800 whitespace-pre-line">{{ $job->desc }}</p>
            </div>
            <div>
              <h2 class="text-lg font-semibold mb-1">Requirements</h2>
              <p class="text-gray-800 whitespace-pre-line">{{ $job->requirement }}</p>
            </div>
          </div>
        </div>

        {{-- Apply Button --}}
        @if($hasApplied)
          <button disabled class="bg-gray-400 text-white px-6 py-2 rounded-lg text-sm font-medium cursor-not-allowed">
            Sudah Apply
          </button>
          <p class="text-sm text-gray-600">Anda sudah mengajukan lamaran untuk pekerjaan ini pada {{ $applicationDate->format('d M Y H:i') }}</p>
        @else
          <form action="{{ route('students.applyJob', ['id' => auth()->user()->student->id_student, 'id_job' => $job->id_job]) }}" method="POST">
            @csrf
            <button type="submit" class="bg-[#081F5C] hover:bg-[#0a2a85] text-white px-6 py-2 rounded-lg text-sm font-medium">
              Apply
            </button>
          </form>
        @endif

      </div>
    </main>
  </div>
</body>
</html>