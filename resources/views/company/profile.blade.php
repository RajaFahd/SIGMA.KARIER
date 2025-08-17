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
    <title>SIGMA-Company</title>
</head>
<body class="bg-[#FEFCFF]">
    <div class="flex">
        @include('company.template.sidebar')
          
        <main class="flex-1 p-6 ml-64">
            @include('company.template.navbar')
          
            <!-- Greeting Section -->
            <div class="bg-[#081F5C] text-[#FEFCFF] p-6 rounded-xl my-6">
                <h2 class="text-2xl font-bold">Greetings, {{ $company->name }}!</h2>
                <p class="mt-1 text-sm">Collaborate with Sigma to engage promising talents ready for professional growth.</p>
            </div>
          
            <!-- Profile Overview -->
            <div class="flex items-start gap-8 mb-8">
                <!-- Logo -->
                <div class="w-36 h-36 bg-[#FEFCFF] flex items-center justify-center overflow-hidden">
                    @if($company->first() && $company->first()->img)
                        <img src="{{ asset('storage/'.$company->img) }}" alt="{{ $company->name }}" class="object-contain w-full h-full">
                    @else
                        <div class="text-5xl w-full h-full object-cover rounded-full bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-user text-gray-500"></i>
                        </div>
                    @endif
                </div>
          
                <!-- Info -->
                <div class="flex-1">
                    <h3 class="text-2xl font-bold text-[#081F5C] mb-2">{{ strtoupper($company->name) }}</h3>
                    <div class="grid grid-cols-4 gap-4 text-md">
                        <div>
                            <p class="text-[#081F5C]"><i class="fa-solid fa-industry my-auto mr-2 text-2xl"></i>Industry</p>
                            <p class="text-[#081F5C] font-semibold">{{ $company->industry }}</p>
                        </div>
                        <div>
                            <p class="text-[#081F5C]"><i class="fa-solid fa-briefcase my-auto mr-2 text-2xl"></i>Vacancy</p>
                            <p class="text-[#081F5C] font-semibold">{{ $vacancyCount }}</p>
                        </div>
                        <div>
                            <a href="{{ route('companies.profileConnection', ['id' => $company->id_company]) }}">
                                <p class="text-[#081F5C]"><i class="fa-solid fa-briefcase my-auto mr-2 text-2xl"></i>Connection</p>
                                <p class="text-[#081F5C] font-semibold">{{ $connectionCount }}</p>
                            </a>
                        </div>
                        <div>
                            <p class="text-[#081F5C]"><i class="fa-solid fa-location-dot my-auto mr-2 text-2xl"></i>Location</p>
                            <p class="text-[#081F5C] font-semibold">{{ $company->address }}</p>
                        </div>
                    </div>
                    <a href="{{ route('companies.editProfile', ['id' => $company->id_company]) }}" class="mt-4 inline-block bg-[#081F5C] text-[#FEFCFF] text-sm px-4 py-2 rounded-md">Update</a>
                </div>
            </div>
          
            <!-- Profile Section -->
            <div class="mb-6">
                <h4 class="text-xl font-bold text-[#081F5C] mb-2">PROFILE</h4>
                <p class="text-sm text-justify leading-relaxed text-[#081F5C]">
                    {{ $company->desc }}
                </p>
            </div>
          
            <!-- Additional Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-[#081F5C]">
                <div>
                    <p class="font-bold mb-1">Website</p>
                    <a href="{{ $company->website }}" class="text-blue-600 hover:underline" target="_blank">{{ $company->website }}</a>
                </div>
                <!-- <div>
                    <p class="font-bold mb-1">Social Media</p>
                    <div class="flex gap-4 mt-1">
                        <a href="#"><i class="fa-brands fa-square-instagram text-2xl"></i></a>
                        <a href="#"><i class="fa-brands fa-linkedin text-2xl"></i></a>
                        <a href="#"><i class="fa-brands fa-x-twitter text-2xl"></i></a>
                    </div>
                </div> -->
            </div>
        </main>
    </div>
</body>
</html>
