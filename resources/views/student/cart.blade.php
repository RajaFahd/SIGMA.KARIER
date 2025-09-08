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
        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            
            {{-- Alert untuk pembayaran tertunda --}}
            @if($hasPendingPayment)
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-yellow-500"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium">Anda memiliki pembayaran yang belum diselesaikan!</p>
                        <p class="text-sm mt-1">
                            Silakan selesaikan pembayaran Anda di halaman 
                            <a href="{{ route('students.showPayment', ['id' => $student->id_student]) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                Payment
                            </a> 
                            atau 
                            <form action="{{ route('students.destroyPayment', ['id' => $student->id_student, 'id_payment' => $pendingPayment->id_payment]) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                                    Batalkan Pembayaran
                                </button>
                            </form>
                            untuk melanjutkan.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            @include('student.template.navbar')

            <div class="container mx-auto px-6 py-8">
                <h1 class="text-3xl font-bold mb-8">Your Cart</h1>
            
                @if($cartItems->isEmpty())
                    <div class="bg-white dark:bg-gray-800 dark:text-[#FEFCFF] rounded-lg shadow-md p-6 text-center">
                        <i class="fas fa-shopping-cart text-5xl text-gray-500 mb-4"></i>
                        <h3 class="text-xl font-medium text-gray-700 dark:text-gray-300 mb-2">Your cart is empty</h3>
                        <p class="text-gray-500 mb-6">Add some mentorship or class to get started</p>
                    </div>
                @else
                    <div class="grid gap-6">
                        <!-- Hapus bagian overlay stok habis dan ubah kondisi checkout -->
                        <div class="bg-white dark:bg-gray-800 dark:text-[#FEFCFF] rounded-lg shadow-md overflow-hidden">
                            @foreach($cartItems as $item)
                            <div class="relative p-6 border-b last:border-b-0 flex justify-between items-start">
                                <!-- Item Info -->
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold">
                                        {{ $item->item->topic ?? $item->item->title ?? 'Item tidak ditemukan' }}
                                        <span class="text-sm font-normal text-gray-500 dark:text-gray-300 ml-2">(x{{ $item->quantity }})</span>
                                    </h3>
                            
                                    <div class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                                        @if($item->item_type === 'App\Models\Mentorship' && $item->item)
                                            <p class="mb-1">
                                                <i class="fas fa-calendar-day mr-2 text-[#081F5C] dark:text-[#FEFCFF]"></i>
                                                {{ $item->item->date->format('d M Y') }}
                                            </p>
                                            <p class="mb-1">
                                                <i class="fas fa-clock mr-2 text-[#081F5C] dark:text-[#FEFCFF]"></i>
                                                {{ $item->item->start_time->format('H:i') }} - 
                                                {{ $item->item->end_time->format('H:i') }}
                                            </p>
                                        @endif
                            
                                        <p class="mb-1">
                                            <i class="fas fa-money-bill-wave mr-2 text-[#081F5C] dark:text-[#FEFCFF]"></i>
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            
                                <!-- Actions -->
                                <div class="flex items-center space-x-4">
                                    <form action="{{ route('students.destroyCart', ['id' => $student->id_student, 'id_cart' => $item->id_cart]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                            
                        <!-- Bagian Summary -->
                        <div class="bg-white dark:bg-gray-800 dark:text-[#FEFCFF] rounded-lg shadow-md p-6">
                            <div class="flex justify-between items-center mb-4">
                                <span class="font-medium">Subtotal</span>
                                <span class="font-bold">
                                    Rp {{ number_format($cartItems->sum('price'), 0, ',', '.') }}
                                </span>
                            </div>
                            
                            @if($hasPendingPayment)
                                <button class="w-full bg-gray-400 text-white py-3 rounded-lg cursor-not-allowed" disabled>
                                    Selesaikan Pembayaran Terlebih Dahulu
                                </button>
                            @elseif($cartItems->isEmpty())
                                <button class="w-full bg-gray-400 text-white py-3 rounded-lg cursor-not-allowed" disabled>
                                    Keranjang kosong
                                </button>
                            @else
                                <form action="{{ route('students.createPayment', ['id' => $student->id_student]) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="cart_hash" value="{{ $currentCartHash }}">
                                    <button type="submit" class="w-full bg-[#081F5C] text-white dark:bg-blue-500 dark:text-[#FEFCFF] dark:hover:bg-blue-700 py-3 rounded-lg hover:bg-[#0a2c7c] transition">
                                        Proceed to Checkout
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </main>
    </div>

    {{-- Floating alert script --}}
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
            const alert = document.createElement('div');
            alert.className = `fixed top-4 right-4 px-4 py-3 rounded shadow-md z-50 ${
                type === 'success' ? 'bg-green-100 text-green-700' : 
                type === 'error' ? 'bg-red-100 text-red-700' : 
                'bg-yellow-100 text-yellow-700'
            }`;
            alert.innerHTML = `<strong>${message}</strong>`;
            document.body.appendChild(alert);
            setTimeout(() => alert.remove(), 4000);
        }

        @if(session('success'))
            showAlert('success', '{{ session('success') }}');
        @endif
        @if(session('error'))
            showAlert('error', '{{ session('error') }}');
        @endif
        @if(session('info'))
            showAlert('error', '{{ session('info') }}');
        @endif
    </script>
</body>
</html>
