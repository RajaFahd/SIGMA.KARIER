<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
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
    <title>SIGMA-Mentor</title>
</head>
<body class="bg-[#FEFCFF]">
    <div class="flex">
        @include('mentor.template.sidebar')

        <!-- Main Content -->
        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            @include('mentor.template.navbar')

            <div class="my-8 px-6">
                <h1 class="text-2xl font-semibold text-[#081F5C]">Class</h1>
                <p class="text-sm text-[#081F5C]">Welcome on board! Let's light up the session!</p>
            </div>

            <!-- Class List -->
            <div class="bg-white rounded-xl shadow-md p-6">
                @if($classes->isEmpty())
                    <div class="text-center py-8">
                        <i class="fas fa-book-open text-4xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-700">No Classes Available</h3>
                        <p class="text-gray-500 mt-1">There are currently no classes to display</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($classes as $class)
                        <div class="border rounded-lg p-4 hover:shadow-lg transition duration-300">
                            <!-- Class Image -->
                            @if($class->img)
                            <div class="h-40 overflow-hidden rounded-lg mb-4">
                                <img src="{{ asset('storage/'.$class->img) }}" alt="{{ $class->title }}" class="w-full h-full object-cover">
                            </div>
                            @else
                            <div class="h-40 bg-gray-100 rounded-lg mb-4 flex items-center justify-center">
                                <i class="fas fa-book-open text-3xl text-gray-400"></i>
                            </div>
                            @endif

                            <!-- Class Details -->
                            <div>
                                <h3 class="text-lg font-bold text-[#081F5C] mb-2">{{ $class->title }}</h3>
                                <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $class->description }}</p>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-semibold text-[#00189D]">
                                        Rp {{ number_format($class->price, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if($classes->hasPages())
                    <div class="mt-8">
                        {{ $classes->links() }}
                    </div>
                    @endif
                @endif
            </div>
        </main>
    </div>
</body>
</html>