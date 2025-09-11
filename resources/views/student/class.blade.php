<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    <title>SIGMA-Student</title>
    <style>
      body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    <div class="flex">
        @include('student.template.sidebar')
        
        <main class="flex-1 ml-0 lg:ml-64 pb-6 min-h-screen">
            @include('student.template.navbar')

            <!-- Alert Container -->
            <div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-xs"></div>

            <h2 class="text-3xl font-bold my-6 px-6">
                Available Classes
            </h2>

            <!-- Grid Card Class -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 px-6">
                @forelse($classes as $class)
                    <div class="bg-white dark:bg-gray-800 dark:text-[#FEFCFF] rounded-xl shadow-md p-4 flex flex-col">
                        @if($class->img)
                            <img src="{{ $class->img ? asset('storage/' . $class->img) : 'https://via.placeholder.com/250x150' }}" alt="Class Image" class="w-full h-48 object-cover rounded-lg mb-3">
                        @else
                            <div class="text-6xl bg-gray-200 flex items-center justify-center w-full h-48 object-cover rounded-lg mb-3">
                                <i class="fas fa-chalkboard-user text-gray-500"></i>
                            </div>
                        @endif

                        <h3 class="text-lg font-semibold text-[#081F5C] dark:text-[#FEFCFF] mb-2">{{ $class->title }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-300 flex-1">
                            {{ Str::limit($class->description, 100) }}
                        </p>
                        <a href="{{ route('students.showDetailClass', ['id' => $student->id_student, 'id_class' => $class->id_class]) }}" class="text-blue-600 dark:text-blue-300 text-sm underline">Detail</a>
                        <div class="mt-4">
                            <p class="text-sm text-gray-600 dark:text-gray-300">
                                <i class="fas fa-money-bill-wave mr-2"></i>
                                Rp {{ number_format($class->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <!-- Add to Cart -->
                        <button 
                            onclick="addToCart('{{ $class->id_class }}', 'class', event)" 
                            class="mt-4 bg-[#002157] hover:bg-[#001530] dark:bg-blue-500 dark:hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-sm flex items-center justify-center">
                            <i class="fas fa-cart-plus mr-2"></i> Add to Cart
                        </button>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-sm max-w-md mx-auto">
                            <i class="fas fa-calendar-times text-5xl text-gray-300 mb-4"></i>
                            <h3 class="text-xl font-medium text-gray-700 dark:text-gray-200 mb-2">No Classes Available</h3>
                            <p class="text-gray-500 dark:text-gray-400 mb-6">There are currently no classes available</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($classes->hasPages())
                <div class="mt-8">
                    {{ $classes->links() }}
                </div>
            @endif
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
                <button onclick="this.parentElement.remove()" class="ml-4">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            alertContainer.appendChild(alert);
            setTimeout(() => alert.remove(), 5000);
        }

        function addToCart(itemId, itemType, e) {
            const button = e.currentTarget;
            const originalText = button.innerHTML;

            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Adding...';
            button.disabled = true;

            fetch("{{ route('students.addCart', ['id' => $student->id_student]) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ item_id: itemId, item_type: itemType })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showAlert('success', data.message);
                } else {
                    showAlert('error', data.message);
                }
            })
            .catch(() => {
                showAlert('error', 'Failed to add to cart');
            })
            .finally(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }
    </script>
</body>
</html>
