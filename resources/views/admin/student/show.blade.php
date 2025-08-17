<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SIGMA - Manage Students</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>body { font-family: 'Poppins', sans-serif; }</style>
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
            <h1 class="text-2xl font-bold mb-4 text-[#081F5C]">Student Detail</h1>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-start gap-6">
                    @if($student->img)
                        <img src="{{ asset('storage/'.$student->img) }}" alt="Profile" class="w-40 h-40 rounded-xl object-cover">
                    @else
                        <div class="w-40 h-40 bg-gray-100 flex items-center justify-center rounded-xl text-gray-500">No Image</div>
                    @endif

                    <div class="text-[#081F5C] space-y-2">
                        <p><strong>Full Name:</strong> {{ $student->full_name }}</p>
                        <p><strong>ID:</strong> {{ $student->id_student }}</p>
                        <p><strong>User ID:</strong> {{ $student->id_user }}</p>
                        <p><strong>Email:</strong> {{ $student->user->email ?? '-' }}</p>
                        <p><strong>University:</strong> {{ $student->university }}</p>
                        <p><strong>Major:</strong> {{ $student->major }}</p>
                        <p><strong>Phone:</strong> {{ $student->phone }}</p>
                        <p><strong>Gender:</strong> {{ ucfirst($student->gender) }}</p>
                        <p><strong>Birth Date:</strong> {{ $student->birth_date }}</p>
                        <p><strong>Membership:</strong> 
                            <span class="px-2 py-1 rounded text-sm {{ $student->membership ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $student->membership ? 'Member' : 'Non-member' }}
                            </span>
                        </p>
                        <p><strong>Experience:</strong><br>{{ $student->experience }}</p>
                        <p><strong>Address:</strong><br>{{ $student->address }}</p>
                        <p><strong>Social Media:</strong> {{ $student->sosmed }}</p>
                        @if ($student->cv)
                            <p><strong>CV:</strong> <a href="{{ asset('storage/'.$student->cv) }}" class="text-blue-600 underline" target="_blank">View</a></p>
                        @endif
                        @if ($student->portfolio)
                            <p><strong>Portfolio:</strong> <a href="{{ asset('storage/'.$student->portfolio) }}" class="text-blue-600 underline" target="_blank">View</a></p>
                        @endif
                    </div>
                </div>
                <div class="mt-6">
                    <a href="{{ route('admin.students.index', ['id' => $admin->id_admin]) }}" class="text-sm text-[#00189D] hover:underline">← Back to list</a>
                </div>
            </div>
        </div>
    </main>
  </div>
</body>
</html>
