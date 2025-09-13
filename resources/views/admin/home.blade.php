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
    <title>SIGMA-Admin</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    <div class="flex">
        @include('admin.template.sidebar')

        <!-- Main Content -->
        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            @include('admin.template.navbar')
            
            <!-- Alert System -->
            <div x-data="{
                showAlert: false,
                alertMessage: '',
                alertType: '',
                init() {
                    // Check for success message
                    @if(session('success'))
                        this.showAlert('success', '{{ session('success') }}');
                    @endif
                    
                    // Check for error message
                    @if(session('error'))
                        this.showAlert('error', '{{ session('error') }}');
                    @endif
                },
                showAlert(type, message) {
                    this.alertType = type;
                    this.alertMessage = message;
                    this.showAlert = true;
                    setTimeout(() => {
                        this.showAlert = false;
                    }, 3000);
                }
            }">
                <!-- Success Alert -->
                <div x-show="showAlert && alertType === 'success'"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-2"
                     class="fixed top-4 right-4 z-50 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg w-full max-w-xs">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <strong class="font-semibold">Success!</strong>
                            <span x-text="alertMessage" class="block sm:inline"></span>
                        </div>
                        <button @click="showAlert = false" class="ml-4 text-green-500 hover:text-green-700">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Error Alert -->
                <div x-show="showAlert && alertType === 'error'"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-2"
                     class="fixed top-4 right-4 z-50 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-lg w-full max-w-xs">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <strong class="font-semibold">Error!</strong>
                            <span x-text="alertMessage" class="block sm:inline"></span>
                        </div>
                        <button @click="showAlert = false" class="ml-4 text-red-500 hover:text-red-700">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="CurrentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex justify-between px-6">
              <h1 class="text-2xl font-bold mb-6">Welcome, Admin!</h1>
            </div>
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 px-6 mb-8">
                <!-- Card: Total Students -->
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6">
                    <h3 class="text-lg font-semibold mb-2">Total Students</h3>
                    <p class="text-3xl font-bold">{{ $totalStudents }}</p>
                </div>

                <!-- Card: Total Mentors -->
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6">
                    <h3 class="text-lg font-semibold mb-2">Total Mentors</h3>
                    <p class="text-3xl font-bold">{{ $totalMentors }}</p>
                </div>

                <!-- Card: Total Companies -->
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6">
                    <h3 class="text-lg font-semibold mb-2">Total Companies</h3>
                    <p class="text-3xl font-bold">{{ $totalCompanies }}</p>
                </div>

                <!-- Card: Total Job -->
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6">
                    <h3 class="text-lg font-semibold mb-2">Total Job Vacancy</h3>
                    <p class="text-3xl font-bold">{{ $totalJob }}</p>
                </div>

                <!-- Card: Total Mentorship -->
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6">
                    <h3 class="text-lg font-semibold mb-2">Total Mentorship</h3>
                    <p class="text-3xl font-bold">{{ $totalMentorship }}</p>
                </div>
            </div>

            <!-- Banner Management Section -->
            <div class="px-6">
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6 mb-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold">Homepage Banner Management</h2>
                        <button onclick="openAddModal()" class="bg-[#081F5C] dark:bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-[#0a2a85] transition">
                            <i class="fas fa-plus mr-2"></i> Add New Banner
                        </button>
                    </div>

                    <!-- Banner Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="bg-gray-100 dark:bg-gray-950 ">
                                    <th class="px-4 py-2 text-left">No</th>
                                    <th class="px-4 py-2 text-left">Image</th>
                                    <th class="px-4 py-2 text-left">Type</th>
                                    <th class="px-4 py-2 text-left">Created At</th>
                                    <th class="px-4 py-2 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($homepages as $index => $homepage)
                                    <tr class="border-b">
                                        <td class="px-4 py-3">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3">
                                            <img src="{{ asset('storage/' . $homepage->img) }}" alt="Banner" class="w-auto h-12 object-cover rounded">
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                                                {{ $homepage->type }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">{{ $homepage->created_at->format('d M Y') }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex space-x-2">
                                                <button onclick="openEditModal({{ $homepage }})" class="text-blue-600 hover:text-blue-800">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('admin.homepage.delete', ['id' => $admin->id_admin, 'id_homepage' => $homepage->id_homepage]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this banner?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                                            No banners found. Click "Add New Banner" to create one.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Add/Edit Banner Modal -->
    <div id="bannerModal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-[#081F5C]" id="modalTitle">Add New Banner</h3>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="bannerForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="formMethod" name="_method" value="POST">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-[#081F5C] mb-2">Type</label>
                    <select name="type" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#081F5C]">
                        <option value="banner">Banner</option>
                        <option value="rating">Rating</option>
                        <option value="logo_mitra">Partner Logo</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-[#081F5C] mb-2">Image</label>
                    <input type="file" name="img" accept="image/*" class="w-full px-3 py-2 border rounded-lg">
                    <p class="text-xs text-gray-500 mt-1">Recommended size: 1200x400px for banners</p>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                        Cancel
                    </button>
                    <button type="submit" class="bg-[#081F5C] text-white px-4 py-2 rounded-lg hover:bg-[#0a2a85]">
                        Save Banner
                    </button>
                </div>
            </form>
        </div>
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
        // Modal functions
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add New Banner';
            document.getElementById('bannerForm').action = "{{ route('admin.homepage.store', ['id' => $admin->id_admin]) }}";
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('bannerModal').classList.remove('hidden');
        }

        function openEditModal(homepage) {
            document.getElementById('modalTitle').textContent = 'Edit Banner';
            const id = {{ auth()->user()->admin->id_admin }};
            document.getElementById('bannerForm').action = `/admin/${id}/manage-banner/${homepage.id_homepage}`;
            document.getElementById('formMethod').value = 'PUT';
            
            // Set current values
            document.querySelector('select[name="type"]').value = homepage.type;
            
            document.getElementById('bannerModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('bannerModal').classList.add('hidden');
            // Reset form
            document.getElementById('bannerForm').reset();
        }

        // Close modal when clicking outside
        document.getElementById('bannerModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>