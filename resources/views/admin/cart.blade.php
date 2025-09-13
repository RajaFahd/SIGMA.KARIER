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
      .card-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      }
    </style>
    <title>SIGMA-Admin</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
  <div class="flex min-h-screen">
      @include('admin.template.sidebar')
      
      @php
          function getItemName($item) {
              if ($item instanceof \App\Models\ClassModel) {
                  return $item->title;
              } elseif ($item instanceof \App\Models\Mentorship) {
                  return $item->topic;
              }
              return 'Unknown';
          }
      @endphp
      
      <main class="flex-1 pb-6 ml-0 lg:ml-64">
          @include('admin.template.navbar')
          <div class="max-w-6xl mx-auto px-6">
              <!-- Header Section -->
              <div class="flex justify-between items-center mb-8">
                  <h1 class="text-3xl font-bold">Kelola Keranjang</h1>
              </div>
  
              <!-- Search and Bulk Action Section -->
              <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 mb-6">
                  <!-- Search Form -->
                  <form action="{{ route('admin.cart.show', ['id' => auth()->user()->admin->id_admin]) }}" method="GET" class="mb-6">
                      <div class="flex items-center space-x-4">
                          <div class="relative flex-1">
                              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                  <i class="fas fa-search text-gray-400"></i>
                              </div>
                              <input type="text" name="search" placeholder="Cari item..." 
                                     value="{{ request('search') }}"
                                     class="bg-transparent pl-10 pr-4 py-3 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                          </div>
                          <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg transition flex items-center">
                              <i class="fas fa-search mr-2"></i> Cari
                          </button>
                      </div>
                  </form>
                  
                  @if(request()->has('search') && !empty(request('search')) && $hasSearchResults)
                  <div class="mb-6">
                      <form action="{{ route('admin.cart.bulkDelete', ['id' => $admin->id_admin]) }}" method="POST">
                          @csrf
                          @method('DELETE')
                          <input type="hidden" name="search" value="{{ request('search') }}">
                          <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg transition flex items-center"
                                  onclick="return confirm('Yakin ingin menghapus SEMUA {{ $carts->count() }} item dengan pencarian \'{{ request('search') }}\'?')">
                              <i class="fas fa-trash-alt mr-2"></i> 
                              Hapus Semua ({{ $carts->count() }}) Item "{{ request('search') }}"
                          </button>
                      </form>
                  </div>
                  @endif
              </div>
  
              <!-- Cart Items Section -->
              <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                  @if($carts->isEmpty())
                      <div class="p-8 text-center">
                          <i class="fas fa-shopping-cart text-5xl text-gray-300 mb-4"></i>
                          <h3 class="text-xl font-medium text-gray-600 dark:text-gray-300">Keranjang kosong</h3>
                          <p class="text-gray-500 mt-2">Tidak ada item di keranjang</p>
                      </div>
                  @else
                      <div class="divide-y divide-gray-200">
                          @foreach($carts as $cart)
                          <div class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700  transition card-hover">
                              <div class="flex justify-between items-center">
                                  <div class="flex-1">
                                      <div class="flex items-center space-x-4">
                                          <div class="bg-blue-100 text-blue-800 p-3 rounded-lg">
                                              @if($cart->item_type === 'App\Models\ClassModel')
                                                  <i class="fas fa-chalkboard-teacher text-lg"></i>
                                              @else
                                                  <i class="fas fa-user-graduate text-lg"></i>
                                              @endif
                                          </div>
                                          <div>
                                              <h3 class="font-semibold">{{ getItemName($cart->item) }}</h3>
                                              <div class="flex flex-wrap gap-x-4 gap-y-2 mt-1 text-sm">
                                                  <span class="flex items-center">
                                                      <i class="fas fa-user mr-2 text-gray-400"></i>
                                                      Student #{{ $cart->id_student }}
                                                  </span>
                                                  <span class="flex items-center">
                                                      <i class="fas fa-tag mr-2 text-gray-400"></i>
                                                      {{ class_basename($cart->item_type) }}
                                                  </span>
                                                  <span class="flex items-center">
                                                      <i class="fas fa-hashtag mr-2 text-gray-400"></i>
                                                      ID: {{ $cart->item_id }}
                                                  </span>
                                                  <span class="flex items-center">
                                                      <i class="fas fa-calculator mr-2 text-gray-400"></i>
                                                      Qty: {{ $cart->quantity }}
                                                  </span>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="ml-4">
                                      <form action="{{ route('admin.cart.destroy', [
                                          'id' => auth()->user()->admin->id_admin,
                                          'item' => $cart->id_cart, // Gunakan ID cart langsung, bukan nama item
                                          'id_student' => $cart->id_student
                                      ]) }}" method="POST">
                                          @csrf
                                          @method('DELETE')
                                          <button type="submit" 
                                                  class="text-red-500 hover:text-red-700 p-2 rounded-full hover:bg-red-50 transition"
                                                  onclick="return confirm('Hapus item ini?')">
                                              <i class="fas fa-trash"></i>
                                          </button>
                                      </form>
                                  </div>
                              </div>
                          </div>
                          @endforeach
                      </div>
                  @endif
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
  </script>
</body>
</html>