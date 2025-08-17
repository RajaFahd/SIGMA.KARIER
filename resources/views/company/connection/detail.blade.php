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
      .skill-badge {
        @apply bg-gray-200 px-2 py-1 rounded text-xs;
      }
    </style>
    <title>SIGMA-Company</title>
</head>
<body class="bg-[#FEFCFF]">
    <div class="flex">
        @include('company.template.sidebar')
        
        <main class="flex-1 p-6 ml-64">
            @include('company.template.navbar')
            
            <!-- Welcome Box -->
            <div class="bg-[#081F5C] text-[#FEFCFF] rounded-lg p-6 my-6">
                <h3 class="text-xl font-semibold">Student Detail</h3>
                <p class="text-sm mt-1">View detailed information about {{ $student->full_name }}</p>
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
                </div>
                
                <!-- Profile Stats -->
                <div class="w-3/4 text-[#081F5C]">
                    <div class="flex gap-10 mt-4">
                        <div class="text-start">
                            <i class="fa-solid fa-graduation-cap text-3xl"></i>
                            <p class="font-bold text-lg">{{ $student->university }}</p>
                            <p class="text-sm">{{ $student->major }}</p>
                        </div>
                    </div>
                    
                    <h4 class="font-bold my-2">ABOUT</h4>
                    <p class="text-sm">{{ $student->desc }}</p>
                </div>
            </div>

            <!-- Information Section -->
            <div class="mt-10 grid grid-cols-2 gap-6 text-sm text-[#081F5C]">
                <div class="space-y-2">
                    <h5 class="font-bold text-[#081F5C] mb-3 text-lg">BASIC INFORMATION</h5>
                    <p><strong>Full Name:</strong> {{ $student->full_name }}</p>
                    <p><strong>Gender:</strong> {{ ucfirst($student->gender) }}</p>
                    <p><strong>Birth Date:</strong> {{ \Carbon\Carbon::parse($student->birth_date)->format('d F Y') }}</p>
                    <p><strong>Email:</strong> {{ $student->user->email }}</p>
                    <p><strong>Phone:</strong> (+62){{ $student->phone }}</p>
                    <p><strong>Address:</strong> {{ $student->address }}</p>
                    <p><strong>LinkedIn:</strong>
                        @if($student->sosmed)
                            <a href="{{ $student->sosmed }}" class="text-blue-600 underline ml-1">View Profile LinkedIn</a>
                        @else
                            <span class="text-gray-500">Not provided</span>
                        @endif
                    </p>
                </div>
                
                <div class="space-y-2">
                    <p class="mt-2"><strong>Experience:</strong></p>
                    <p>{{ $student->experience }}</p>
                    
                    @php
                        $skills = [];
                        $positions = [];

                        foreach ($student->field as $fields) {
                            $fieldkills = explode(',', $fields->skill);
                            $fieldsPositions = explode(',', $fields->position);
                        
                            $skills = array_merge($skills, array_map('trim', $fieldkills));
                            $positions = array_merge($positions, array_map('trim', $fieldsPositions));
                        }
                    
                        $skills = array_unique($skills);
                        $positions = array_unique($positions);
                    @endphp
                    
                    <p class="mt-2"><strong>Skills:</strong></p>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($skills as $skill)
                            <span class="skill-badge">{{ $skill }}</span>
                        @empty
                            <span class="text-gray-500 italic">No skills listed</span>
                        @endforelse
                    </div>

                    <p class="mt-2"><strong>Positions:</strong></p>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($positions as $position)
                            <span class="skill-badge">{{ $position }}</span>
                        @empty
                            <span class="text-gray-500 italic">No positions listed</span>
                        @endforelse
                    </div>

                    <p class="mt-2"><strong>CV:</strong>
                        @if($student->cv)
                            <a href="{{ asset('storage/cv/' . $student->cv) }}" class="text-blue-600 underline ml-1">Download</a>
                        @else
                            <span class="text-gray-500">Not provided</span>
                        @endif
                    </p>
                    
                    <p><strong>Portfolio:</strong>
                        @if($student->portfolio)
                            <a href="{{ asset('storage/portfolio/' . $student->portfolio) }}" class="text-blue-600 underline ml-1">Download</a>
                        @else
                            <span class="text-gray-500">Not provided</span>
                        @endif
                    </p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>