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
    <title>SIGMA-Student</title>
</head>
<body class="bg-[#FEFCFF]">
    <div class="flex">
        @include('student.template.sidebar')
        <!-- Main Content -->
        <main class="flex-1 p-6 ml-64">
            @include('student.template.navbar')
            <!-- Welcome Box -->
            <div class="bg-[#081F5C] text-[#FEFCFF] rounded-lg p-6 mt-6">
                <h3 class="text-xl font-semibold">Hai, {{ $student->full_name }}!</h3>
                <p class="text-sm mt-1">"Ready to start your journey with mentorship and internship from Sigma?"</p>
            </div>
            <!-- Profile Section -->
            <div class="mt-8 flex gap-6">
                <!-- Profile Info -->
                <div class="w-1/4 text-center text-[#081F5C]">
                    <div class="w-24 h-24 rounded-full overflow-hidden bg-gray-200 flex justify-center items-center mx-auto">
                        @if($student->first() && $student->first()->img)
                            <img src="{{ asset('storage/' . ($student->img ?? 'default.jpg')) }}" alt="Foto {{ $student->full_name }}" class="rounded-full w-24 h-24 mx-auto">
                        @else
                            <div class="text-4xl w-24 h-24 object-cover rounded-full bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-user text-gray-500"></i>
                            </div>
                        @endif
                    </div>
                    <p class="font-semibold mt-2">{{ $student->full_name }}</p>
                    <a href="{{ route('students.editProfile', ['id' => $student->id_student]) }}" class="bg-[#081F5C] text-[#FEFCFF] mt-2 inline-block px-4 py-1 rounded-lg">Update</a>
                </div>
                <!-- Profile Description -->
                <div class="w-3/4 text-[#081F5C]">
                    <div class="flex gap-10 mt-4">
                        <div class="text-start">
                            <a href="{{ route('students.profileApply', ['id' => $student->id_student]) }}">
                                <i class="fa-solid fa-file-invoice text-3xl"></i>
                                <p class="font-bold text-lg">{{ $applyCount }}</p>
                                <p class="text-sm">Apply</p>
                            </a>
                        </div>
                        <div class="text-start">
                            <a href="{{ route('students.profileMentorship', ['id' => $student->id_student]) }}">
                                <i class="fa-solid fa-people-group text-3xl"></i>
                                <p class="font-bold text-lg">{{ $mentorshipCount }}</p>
                                <p class="text-sm">Mentorship</p>
                            </a>
                        </div>
                        <div class="text-start">
                            <a href="{{ route('students.profileConnection', ['id' => $student->id_student]) }}">
                                <i class="fa-solid fa-people-arrows text-3xl"></i>
                                <p class="font-bold text-lg">{{ $connectionCount }}</p>
                                <p class="text-sm">Connection</p>
                            </a>
                        </div>
                    </div>
                    <h4 class="font-bold my-2">PROFILE</h4>
                    <p class="text-sm">{{ $student->desc }}</p>
                </div>
            </div>
            <!-- Information Section -->
            <div class="mt-10 grid grid-cols-2 gap-6 text-sm text-[#081F5C]">
                <div class="space-y-2">
                    <h5 class="font-bold text-[#081F5C] mb-3 text-lg">INFORMATION</h5>
                    <p><strong>Nama Lengkap:</strong> {{ $student->full_name }}</p>
                    <p><strong>Jenis Kelamin:</strong> {{ ucfirst($student->gender) }}</p>
                    <p><strong>Tanggal Lahir:</strong> {{ \Carbon\Carbon::parse($student->birth_date)->format('d F Y') }}</p>
                    <p><strong>Email:</strong> {{ $student->user->email }}</p>
                    <p><strong>No HP:</strong>(+62){{ $student->phone }}</p>
                    <p><strong>Alamat Domisili:</strong> {{ $student->address }}</p>
                    @php $sosmed = json_decode($student->sosmed, true); @endphp
                    <p><strong>Social Media:</strong>
                        @if($student->sosmed)
                            <a href="{{ $student->sosmed }}" class="text-blue-600 underline">LinkedIn</a>
                        @endif
                    </p>
                </div>
                <div class="space-y-2">
                    <p><strong>Pendidikan:</strong> {{ $student->university }}</p>
                    <p><strong>Jurusan:</strong> {{ $student->major }}</p>
                    <p><strong>Pengalaman:</strong></p>
                    <div style="white-space: pre-line">{{ $student->experience }}</div>
                    @php
                        $skills = [];
                        $positions = [];

                        foreach ($student->field as $field) {
                            $fieldSkills = explode(',', $field->skill);
                            $fieldPositions = explode(',', $field->position);
                        
                            $skills = array_merge($skills, array_map('trim', $fieldSkills));
                            $positions = array_merge($positions, array_map('trim', $fieldPositions));
                        }
                    
                        // Hilangkan duplikat jika perlu
                        $skills = array_unique($skills);
                        $positions = array_unique($positions);
                    @endphp
                    
                    <p class=""><strong>Keahlian:</strong></p>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($skills as $skill)
                            <span class="bg-gray-200 px-2 py-1 rounded">{{ $skill }}</span>
                        @empty
                            <span class="text-gray-500 italic">Belum ada data</span>
                        @endforelse
                    </div>

                    <p class=""><strong>Position:</strong></p>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($positions as $position)
                            <span class="bg-gray-200 px-2 py-1 rounded">{{ $position }}</span>
                        @empty
                            <span class="text-gray-500 italic">Belum ada data</span>
                        @endforelse
                    </div>


                    <!-- CV dan Portofolio -->
                    <p class=""><strong>Curriculum Vitae:</strong>
                        {{ $student->cv }}
                        @if($student->cv)
                            <a href="{{ asset('storage/cv/' . $student->cv) }}" class="ml-2 text-blue-600 underline">Download</a>
                        @endif
                    </p>
                    <p><strong>Portofolio:</strong>
                        {{ $student->portfolio }}
                        @if($student->portfolio)
                            <a href="{{ asset('storage/portfolio/' . $student->portfolio) }}" class="ml-2 text-blue-600 underline">Download</a>
                        @endif
                    </p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>