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
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
    <title>SIGMA-Mentor</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    <div class="flex">
        @include('mentor.template.sidebar')

        <main class="flex-1 pb-6 ml-0 lg:ml-64 min-h-screen">
            @include('mentor.template.navbar')
            
            <!-- Alert Container -->
            <div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-xs"></div>

            <!-- Mentorship Section -->
            <div class="mb-6 px-6">
                <div class="flex justify-between items-center my-6">
                    <h2 class="text-2xl font-bold">My Mentorship</h2>
                    <a href="{{ route('mentors.createMentorship', ['id' => $mentor->id_mentor]) }}" 
                       class="bg-[#081F5C] dark:bg-blue-500 text-white px-4 py-2 rounded-full hover:bg-[#0a2c7c] transition text-xs lg:text-md">
                        <i class="fas fa-plus mr-2"></i>Add New
                    </a>
                </div>

                <!-- Filter Tabs -->
                <div class="flex space-x-6 mb-8 border-b border-gray-200 pb-4">
                    <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}" 
                       class="text-lg font-medium {{ !request('status') ? 'text-[#081F5C] dark:text-blue-500 border-b-2 border-[#081F5C]' : 'text-gray-500 dark:text-gray-300' }}">All</a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'ongoing']) }}" 
                       class="text-lg font-medium {{ request('status') == 'ongoing' ? 'text-[#081F5C] dark:text-blue-500 border-b-2 border-[#081F5C]' : 'text-gray-500 dark:text-gray-300' }}">Active</a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'completed']) }}" 
                       class="text-lg font-medium {{ request('status') == 'completed' ? 'text-[#081F5C] dark:text-blue-500 border-b-2 border-[#081F5C]' : 'text-gray-500 dark:text-gray-300' }}">Completed</a>
                </div>

                <!-- Mentorship Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($mentorships as $mentorship)
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-lg font-bold">{{ $mentorship->topic }}</h3>
                                <span class="px-3 py-1 rounded-full text-xs font-medium 
                                    {{ $mentorship->status == 'ongoing' ? 'bg-blue-100 text-blue-800' : 
                                       ($mentorship->status == 'completed' ? 'bg-green-100 text-green-800' : 
                                       'bg-gray-100 text-gray-800') }}">
                                    {{ ucfirst($mentorship->status) }}
                                </span>
                            </div>
                            
                            <div class="text-sm text-gray-600 dark:text-gray-300 mb-4">
                                <p class="mb-2"><i class="fas fa-calendar-day mr-2 text-[#081F5C] dark:text-gray-100"></i> 
                                    {{ \Carbon\Carbon::parse($mentorship->date)->format('d M Y') }}
                                </p>
                                <p class="mb-2"><i class="fas fa-clock mr-2 text-[#081F5C] dark:text-gray-100"></i> 
                                    {{ \Carbon\Carbon::parse($mentorship->start_time)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($mentorship->end_time)->format('H:i') }}
                                </p>
                                <p><i class="fas fa-money-bill-wave mr-2 text-[#081F5C] dark:text-gray-100"></i> 
                                    Rp {{ number_format($mentorship->price, 0, ',', '.') }}
                                </p>
                            </div>
                            
                            <div class="flex justify-between items-center mt-4">
                                <div class="flex space-x-4">
                                    <button onclick="editMentorship('{{ $mentorship->id_mentorship }}')" 
                                            class="text-blue-500 hover:text-blue-600">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="confirmDelete('{{ $mentorship->id_mentorship }}')" 
                                            class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <div>
                                    <a href="{{ route('mentors.showDetailMentorship', ['id' => $mentor->id_mentor, 'id_mentorship' => $mentorship->id_mentorship]) }}" class="text-blue-600 dark:text-blue-300 text-xs underline">Detail</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-sm max-w-md mx-auto">
                                <i class="fas fa-calendar-times text-5xl text-gray-300 mb-4"></i>
                                <h3 class="text-xl font-medium text-gray-700 dark:text-gray-300 mb-2">No Mentorship Yet</h3>
                                <p class="text-gray-500 mb-6">You have not created any mentorship sessions yet</p>
                                <a href="{{ route('mentors.createMentorship', ['id' => $mentor->id_mentor]) }}" 
                                   class="bg-[#081F5C] dark:bg-blue-500 text-white px-6 py-2 rounded-full hover:bg-[#0a2c7c] dark:hover:bg-blue-600 transition">
                                    Create New
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>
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
                    <strong class="font-medium">${type === 'success' ? 'Sukses!' : 'Error!'}</strong>
                    <span class="block sm:inline">${message}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="ml-4 ${type === 'success' ? 'text-green-700' : 'text-red-700'}">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            alertContainer.appendChild(alert);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 5000);
        }

        // Fungsi untuk edit mentorship
        function editMentorship(id_mentorship) {
            const id = {{ $mentor->id_mentor }}; // Ambil ID mentor dari Blade
            console.log('Edit mentorship ID:', id_mentorship);
            window.location.href = `/mentor/${id}/mentorship/edit/${id_mentorship}`;
        }

        function confirmDelete(id_mentorship) {
            if (confirm('Are you sure you want to delete this mentorship?')) {
                const id = {{ $mentor->id_mentor }};
                const button = event.target.closest('button');
                const originalHtml = button.innerHTML;
                
                // Tampilkan loading
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
                button.disabled = true;
            
                fetch(`/mentor/${id}/mentorship/destroy/${id_mentorship}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => { throw err; });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showAlert('success', data.message);
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        throw new Error(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('error', error.message || 'Failed to delete mentorship');
                })
                .finally(() => {
                    button.innerHTML = originalHtml;
                    button.disabled = false;
                });
            }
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