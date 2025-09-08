<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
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

    <main class="flex-1 pb-6 ml-0 lg:ml-64">
      <div class="p-6 space-y-6">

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
                
                // Listen for custom alert events
                window.addEventListener('trigger-alert', (e) => {
                    this.showAlert(e.detail.type, e.detail.message);
                });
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
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="CurrentColor">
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

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-xl lg:text-3xl font-semibold">Class Detail</h1>
                <p class="text-sm text-gray-600 dark:text-gray-300">ID: {{ $class->id_class }}</p>
            </div>
            <a href="{{ route('students.showClass', ['id'=>$student->id_student]) }}" class="text-sm px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300 dark:bg-gray-800 dark:hover:bg-gray-700 w-full sm:w-auto text-center">
                ← Back
            </a>
        </div>

        {{-- Detail Card --}}
        <div class="bg-white dark:bg-gray-800 dark:text-[#FEFCFF] rounded-xl shadow-md p-4 lg:p-6 grid grid-cols-1 gap-6 text-[#081F5C]">
            <div class="flex flex-col sm:flex-row space-y-4 sm:space-x-4">
                <!-- Class Image -->
                <div class="flex justify-center">
                    @if($class->img)
                        <img src="{{ asset('storage/' . $class->img) }}" alt="Class Image" class="h-48 w-full object-cover rounded-lg">
                    @else
                        <div class="h-48 w-96 rounded-lg bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-book-open text-gray-500 text-4xl"></i>
                        </div>
                    @endif
                </div>

                <!-- Class Title -->
                <div class="text-center space-y-4">
                    <h2 class="text-2xl lg:text-3xl font-bold">{{ $class->title }}</h2>
                    <div class="flex items-center">
                        <i class="fas fa-tag mr-3"></i>
                        <div class="text-left text-md sm:text-lg lg:text-xl">
                            <p class="font-semibold">Price:</p>
                            <p class="text-gray-800 dark:text-gray-300">Rp {{ number_format($class->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="text-sm lg:text-base">
                <div>
                    <h2 class="text-lg lg:text-xl font-semibold">Description</h2>
                    <p class="text-gray-800 dark:text-gray-300 whitespace-pre-line leading-relaxed text-sm lg:text-base">
                        {{ $class->description ?? 'No description available.' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Add to Cart Button Section --}}
        <div class="mt-6 px-0">
            @php
                // Check if class is already in cart
                $inCart = false;
                if(auth()->check() && auth()->user()->student) {
                    $inCart = auth()->user()->student->cart()
                        ->where('item_type', 'class')
                        ->where('item_id', $class->id_class)
                        ->exists();
                }
            @endphp

            @if($inCart)
                <div class="space-y-3 bg-blue-50 p-4 rounded-lg">
                    <button disabled class="bg-gray-400 text-white px-6 py-3 rounded-lg text-sm font-medium cursor-not-allowed w-full flex items-center justify-center">
                        <i class="fas fa-shopping-cart mr-2"></i> Already in Cart
                    </button>
                    <p class="text-sm text-gray-600 text-center">
                        This class is already in your cart.
                    </p>
                </div>
            @else
                <form id="addToCartForm" action="{{ route('students.addCart', ['id' => $student->id_student]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="item_id" value="{{ $class->id_class }}">
                    <input type="hidden" name="item_type" value="class">
                    <button type="submit" class="bg-[#081F5C] hover:bg-[#0a2a85] dark:bg-blue-500 dark:hover:bg-blue-700 text-white px-6 py-3 rounded-lg text-sm font-medium flex items-center justify-center w-full">
                        <i class="fas fa-cart-plus mr-2"></i> Add to Cart
                    </button>
                </form>
            @endif
        </div>
      </div>
    </main>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('addToCartForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const button = this.querySelector('button[type="submit"]');
                const originalText = button.innerHTML;
                
                // Tampilkan loading
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Adding...';
                button.disabled = true;

                // Kirim data sebagai form data, bukan JSON
                const formData = new FormData(this);
                
                fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Trigger custom event untuk Alpine.js
                        const event = new CustomEvent('trigger-alert', {
                            detail: { 
                                type: 'success', 
                                message: data.message 
                            }
                        });
                        window.dispatchEvent(event);
                        
                        // Refresh halaman setelah beberapa detik
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        const event = new CustomEvent('trigger-alert', {
                            detail: { 
                                type: 'error', 
                                message: data.message || 'Failed to add to cart' 
                            }
                        });
                        window.dispatchEvent(event);
                    }
                })
                .catch(error => {
                    const event = new CustomEvent('trigger-alert', {
                        detail: { 
                            type: 'error', 
                            message: 'Failed to add to cart' 
                        }
                    });
                    window.dispatchEvent(event);
                    console.error('Error:', error);
                })
                .finally(() => {
                    button.innerHTML = originalText;
                    button.disabled = false;
                });
            });
        }
    });
  </script>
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
  </script>
</body>
</html>