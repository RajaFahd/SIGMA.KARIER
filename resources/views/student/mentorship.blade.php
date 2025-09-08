<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo/logo_s.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class', // aktifkan dark mode berbasis class
      }
    </script>
    <style>
      body {
        font-family: 'Poppins', sans-serif;
      }
    </style>
    <title>SIGMA-Student</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    <div class="flex">
        @include('student.template.sidebar')

        <main class="flex-1 pb-6 ml-0 lg:ml-64 min-h-screen">
            @include('student.template.navbar')
            
            <!-- Alert Container -->
            <div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-xs"></div>

            <!-- Mentorship Section -->
            <div class="my-6 px-6">
                <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4 my-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-lg lg:text-2xl font-bold">Available Mentorships</h2>
                    </div>
                    <!-- Search Form -->
                    <div class="w-full lg:w-auto">
                        <form method="GET" action="{{ route('students.showMentorship', ['id' => $student->id_student]) }}">
                            <div class="relative flex gap-4">
                                <input type="text" name="search" value="{{ request('search') }}" 
                                       placeholder="Search by mentorship, topic or mentor name..." 
                                       class="w-full px-4 py-3 border-2 border-[#081F5C] dark:border-[#FEFCFF] bg-transparent rounded-full focus:outline-none focus:ring-1 focus:ring-[#081F5C]">
                                <button type="submit" class="text-3xl text-[#081F5C] dark:text-[#FEFCFF]">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Mentorship Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($mentorships as $mentorship)
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                            <div class="flex gap-4 my-4">
                                <div>
                                    @if($mentorship->mentor->first() && $mentorship->mentor->first()->img)
                                        <img src="{{ asset('storage/' . $mentorship->mentor->first()->img) }}" alt="Mentor Photo" class="w-20 h-20 rounded-full object-cover">
                                    @else
                                        <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center">
                                            <i class="fas fa-user text-gray-500"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex justify-between items-start my-auto">
                                    <h3 class="text-xl font-bold">{{ $mentorship->topic }}</h3>
                                </div>
                            </div>
                            
                            <div class="text-sm text-gray-600 dark:text-gray-200 mb-4">
                                <p class="mb-2"><i class="fas fa-calendar-day mr-2"></i> 
                                    {{ \Carbon\Carbon::parse($mentorship->date)->format('d M Y') }}
                                </p>
                                <p class="mb-2"><i class="fas fa-clock mr-2"></i> 
                                    {{ \Carbon\Carbon::parse($mentorship->start_time)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($mentorship->end_time)->format('H:i') }}
                                </p>
                                <p class="mb-2"><i class="fas fa-money-bill-wave mr-2"></i> 
                                    Rp {{ number_format($mentorship->price, 0, ',', '.') }}
                                </p>
                                <p class="mb-2">
                                    <i class="fas fa-user-tie mr-2"></i>
                                    Mentor: 
                                    <a href="{{ route('students.showDetailMentor', ['id' => $student->id_student, 'id_mentor' => $mentorship->mentor->first()->id_mentor]) }}" 
                                       class="hover:underline">
                                        {{ $mentorship->mentor->first()->full_name }}
                                    </a>
                                </p>
                            </div>
                            
                            <div class="flex justify-end mt-4">
                                <button onclick="addToCart('{{ $mentorship->id_mentorship }}', 'mentorship')" 
                                        class="bg-[#081F5C] dark:bg-blue-500 dark:hover:bg-blue-700 text-white px-4 py-2 rounded-full hover:bg-[#0a2c7c] transition flex items-center">
                                    <i class="fas fa-cart-plus mr-2"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-sm max-w-md mx-auto">
                                <i class="fas fa-calendar-times text-5xl text-gray-300 mb-4"></i>
                                <h3 class="text-xl font-medium text-gray-700 dark:text-gray-200 mb-2">No Mentorships Available</h3>
                                <p class="text-gray-500 dark:text-gray-400 mb-6">There are currently no mentorship sessions available</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($mentorships->hasPages())
                    <div class="mt-8">
                        {{ $mentorships->links() }}
                    </div>
                @endif
            </div>
        </main>
    </div>

    <script>
        const darkToggle = document.querySelector("#dark-toggle");
        const html = document.documentElement;
        // Cek preferensi user di localStorage
        if (localStorage.getItem("theme") === "dark") {
          html.classList.add("dark");
          darkToggle.checked = true; // sinkron toggle
        }
      
        // Event toggle
        darkToggle.addEventListener("change", function () {
          if (this.checked) {
            html.classList.add("dark");
            localStorage.setItem("theme", "dark");
          } else {
            html.classList.remove("dark");
            localStorage.setItem("theme", "light");
          }
        });
        // Fungsi untuk menampilkan alert
        function showAlert(type, message) {
            const alertContainer = document.getElementById('alertContainer');
            const alert = document.createElement('div');
            
            alert.className = `p-4 mb-4 rounded-lg shadow-md flex justify-between items-center ${
                type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'
            }`;
            
            alert.innerHTML = `
                <div>
                    <strong class="font-medium">${type === 'success' ? 'Success!' : 'Error!'}</strong>
                    <span class="block sm:inline">${message}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="ml-4 ${type === 'success' ? 'text-green-700' : 'text-red-700'}">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            alertContainer.appendChild(alert);
            
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 5000);
        }

        // Fungsi untuk menambahkan ke cart
        function addToCart(itemId, itemType) {
            const button = event.target;
            const originalText = button.innerHTML;
            
            // Tampilkan loading
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Adding...';
            button.disabled = true;

            fetch("{{ route('students.addCart', ['id' => $student->id_student]) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    item_id: itemId,
                    item_type: itemType
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('success', data.message);
                } else {
                    if (data.message === 'Item sudah dimasukkan ke keranjang') {
                        showAlert('error', data.message);
                    } else {
                        showAlert('error', data.message || 'Gagal menambahkan ke keranjang');
                    }
                }
            })
            .catch(error => {
                showAlert('error', 'Failed to add to cart');
                console.error('Error:', error);
            })
            .finally(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }

        // Tampilkan alert jika ada pesan dari session
        @if(session('success'))
            showAlert('success', '{{ session('success') }}');
        @endif
        @if(session('error'))
            showAlert('error', '{{ session('error') }}');
        @endif
    </script>
</body>
</html>
