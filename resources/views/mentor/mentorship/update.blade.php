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
    <title>SIGMA-Mentor</title>
</head>
<body class="bg-[#FEFCFF]">
    <div class="flex">
        @include('mentor.template.sidebar')

        <main class="flex-1 pb-6 ml-0 lg:ml-64 bg-[#FEFCFF] min-h-screen">
            @include('mentor.template.navbar')
            
            <!-- Alert Container -->
            <div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-xs"></div>

            <div class="max-w-4xl mx-auto px-6">
                <div class="flex justify-between items-center my-8">
                    <h2 class="text-2xl font-bold text-[#081F5C]">Edit Mentorship</h2>
                    <a href="{{ route('mentors.showMentorship', ['id' => $mentor->id_mentor]) }}" 
                       class="w-1/4 text-right flex-row text-[#081F5C] hover:text-[#0a2c7c]">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>

                <form id="mentorshipForm" action="{{ route('mentors.updateMentorship', ['id' => $mentor->id_mentor, 'id_mentorship' => $mentorship->id_mentorship]) }}" method="POST" class="bg-white rounded-2xl shadow-md p-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Kolom Kiri -->
                        <div>
                            <div class="mb-6">
                                <label for="topic" class="block text-sm font-medium text-gray-700 mb-2">Mentorship topic</label>
                                <input type="text" id="topic" name="topic" value="{{ old('topic', isset($mentorship) ? str_replace('MNT#' . $mentorship->id_mentorship . '-', '', $mentorship->topic) : '') }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#081F5C] focus:border-[#081F5C]">
                                <p class="text-xs text-gray-500 mt-1">Topic akan otomatis mengandung kode class</p>
                            </div>

                            <div class="mb-6">
                                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Price (Rp)</label>
                                <input type="number" id="price" name="price" min="0" step="10000" value="{{ $mentorship->price }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#081F5C] focus:border-[#081F5C]">
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div>
                            <div class="mb-11">
                                <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                                <input type="date" id="date" name="date" value="{{ $mentorship->date }}" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#081F5C] focus:border-[#081F5C]" min="{{ date('Y-m-d') }}">
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div>
                                    <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">Start time</label>
                                    <input type="time" id="start_time" name="start_time" value="{{ $mentorship->start_time }}" required
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#081F5C] focus:border-[#081F5C]">
                                </div>
                                <div>
                                    <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">Finish time</label>
                                    <input type="time" id="end_time" name="end_time" value="{{ $mentorship->end_time }}" required
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#081F5C] focus:border-[#081F5C]">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end mt-8">
                        <button type="submit" 
                            class="bg-[#081F5C] text-white px-6 py-2 rounded-full hover:bg-[#0a2c7c] transition flex items-center">
                            Update Mentorship
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Validasi form sebelum submit
        document.getElementById('mentorshipForm').addEventListener('submit', function(e) {
            const startTime = document.getElementById('start_time').value;
            const endTime = document.getElementById('end_time').value;
            
            if (startTime >= endTime) {
                e.preventDefault();
                showAlert('error', 'Waktu selesai harus setelah waktu mulai');
                return false;
            }
            
            return true;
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
            
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 5000);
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