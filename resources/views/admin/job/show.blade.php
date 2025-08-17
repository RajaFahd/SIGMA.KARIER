<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
      body {
        font-family: 'Poppins', sans-serif;
      }
    </style>
    <title>SIGMA-Admin</title>
</head>
<body class="bg-[#FEFCFF]">
  <div class="flex">
    <aside class="w-64 bg-[#FEFCFF] h-screen shadow-md p-6 flex flex-col justify-between fixed top-0 left-0 z-50">
        <!-- Bagian atas -->
        <div>
            <img class="h-12 mb-12" src="{{ asset('logo/logo_side.png') }}" alt="SIGMA Logo">
            <nav class="flex flex-col gap-6 text-sm font-bold text-[#081F5C]">
                <a href="../home" class="hover:bg-[#FFF3B0] px-4 py-2 rounded-lg flex"><i class="fa-solid fa-house h-4 mr-5 mt-1"></i>Home</a>
                <a href="../manage-student" class="hover:bg-[#FFF3B0] px-4 py-2 rounded-lg flex"><i class="fa-solid fa-user-graduate h-4 mr-6 mt-1"></i>Manage Student</a>
                <a href="../manage-mentor" class="hover:bg-[#FFF3B0] px-4 py-2 rounded-lg flex"><i class="fa-solid fa-chalkboard-user h-4 mr-5 mt-1"></i>Manage Mentor</a>
                <a href="../manage-company" class="hover:bg-[#FFF3B0] px-4 py-2 rounded-lg flex"><i class="fa-solid fa-building h-4 mr-7 mt-1"></i>Manage Company</a>
                <a href="../manage-job" class="hover:bg-[#FFF3B0] px-4 py-2 rounded-lg flex"><i class="fa-solid fa-file-invoice h-4 mr-7 mt-1"></i>Manage Job</a>
                <a href="../manage-mentorship" class="hover:bg-[#FFF3B0] px-4 py-2 rounded-lg flex"><i class="fa-solid fa-graduation-cap h-4 mr-5 mt-1"></i>Manage Mentorship</a>
            </nav>
        </div>
    
        <!-- Bagian bawah -->
        <div class="bg-[#081F5C] rounded-4xl w-48 h-48 p-6 text-center relative mx-auto">
            <div class="absolute -top-10 left-1/2 transform -translate-x-1/2 bg-[#FFF3B0] w-20 h-20 rounded-full flex items-center justify-center">
                <i class="fa-solid fa-circle-question text-[#081F5C] text-5xl"></i>
            </div>
    
            <p class="mt-10 text-lg font-bold text-[#FEFCFF]">HELP CENTER</p>
            <p class="text-xs text-[#FEFCFF] mt-1">Have a problem?</p>
            <p class="text-xs text-[#FEFCFF]">Send us a message!</p>
    
            <button class="bg-[#FFF3B0] text-[#081F5C] mt-4 py-2 px-4 rounded-full text-xs font-semibold hover:bg-[#f0e29b] transition">
                Go to help center
            </button>
        </div>
    </aside>

    <main class="flex-1 p-6 ml-64">
      <div class="p-6">
          <div class="flex justify-between items-center mb-6">
              <div>
                  <h1 class="text-2xl font-bold text-[#081F5C]">Job Detail</h1>
                  <p class="text-sm text-gray-600">ID: {{ $job->id_job }}</p>
              </div>
              <div class="flex gap-2">
                  <a href="{{ route('admin.jobs.index', ['id' => $admin->id_admin]) }}" class="text-sm px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">← Back</a>
                  <form action="{{ route('admin.jobs.destroy', ['id' => $admin->id_admin, 'id_job' => $job->id_job]) }}" method="POST" onsubmit="return confirm('Hapus job listing ini?')">
                      @csrf
                      @method('DELETE')
                      <button class="text-sm px-4 py-2 bg-red-100 rounded-md hover:bg-red-200">Delete</button>
                  </form>
              </div>
          </div>
          
          <div class="bg-white rounded-xl shadow-md p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="space-y-2 text-sm">
                  <p><strong>Title:</strong> {{ $job->title }}</p>
                  <p><strong>Company:</strong> {{ $job->company->name ?? '-' }}</p>
                  <p><strong>Created By (Admin):</strong> {{ $job->admin->full_name ?? '-' }}</p>
                  <p><strong>Location:</strong> {{ $job->location }}</p>
                  <p><strong>Work Type:</strong> {{ ucfirst($job->type_work) }}</p>
                  <p><strong>Paid Type:</strong> {{ ucfirst($job->type_paid) }}</p>
                  <p><strong>Quota:</strong> {{ $job->quota ?? '-' }}</p>
                  <p><strong>Deadline:</strong> {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y H:i') }}</p>
                  <p><strong>Status:</strong> 
                      <span class="px-2 py-1 rounded 
                          {{ $job->status === 'verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                          {{ ucfirst($job->status) }}
                      </span>
                  </p>
                  <p><strong>Created At:</strong> {{ \Carbon\Carbon::parse($job->created_at)->format('d M Y H:i') }}</p>
              </div>
          
              <div class="space-y-4 text-sm">
                  <div>
                      <h2 class="font-semibold text-[#081F5C] mb-2">Description</h2>
                      <p class="text-gray-800 whitespace-pre-line">{{ $job->desc }}</p>
                  </div>
          
                  <div>
                      <h2 class="font-semibold text-[#081F5C] mb-2">Requirements</h2>
                      <p class="text-gray-800 whitespace-pre-line">{{ $job->requirement }}</p>
                  </div>
              </div>
          </div>
      </div>
    </main>
  </div>
</body>
</html>