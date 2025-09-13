<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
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

    <main class="flex-1 pb-6 ml-0 lg:ml-64">
      <div class="flex justify-between items-center mb-6 p-6">
        <div>
          <h1 class="text-2xl font-bold">Edit Class</h1>
          <p class="text-sm text-gray-600 dark:text-gray-300">Update class information</p>
        </div>
        <a href="{{ route('admin.classes.index', ['id' => $admin->id_admin]) }}" 
           class="bg-gray-200 dark:bg-gray-800 px-4 py-2 rounded-lg text-sm relative z-50">
          <i class="fas fa-arrow-left mr-1"></i> Back to List
        </a>
      </div>

      <!-- Success Message -->
      @if(session('success'))
      <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
        <p>{{ session('success') }}</p>
      </div>
      @endif

      <!-- Error Message -->
      @if($errors->any())
      <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
        <ul>
          @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif

      <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
        <form method="POST" 
              action="{{ route('admin.classes.update', ['id' => $admin->id_admin, 'id_class' => $class->id_class]) }}" 
              enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-50">
            <!-- Title -->
            <div class="col-span-2">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title*</label>
              <input type="text" name="title" value="{{ old('title', isset($class) ? str_replace('CLS#' . $class->id_class . '-', '', $class->title) : '') }}" 
                     class="bg-transparent w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#00189D] focus:border-transparent" required>
              @error('title') 
                <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
              @enderror
              <p class="text-xs text-gray-500 dark:text-gray-300 mt-1">Title akan otomatis mengandung kode class</p>
            </div>

            <!-- Description -->
            <div class="col-span-2">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
              <textarea name="description" rows="4"
                        class="bg-transparent w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#00189D] focus:border-transparent">{{ old('description', $class->description) }}</textarea>
              @error('description') 
                <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
              @enderror
            </div>

            <!-- Price -->
            <div class="col-span-2 md:col-span-1">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Price*</label>
              <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 dark:text-gray-300">Rp</span>
                <input type="number" name="price" value="{{ old('price', $class->price) }}" 
                       class="bg-transparent w-full border rounded-lg px-3 py-2 pl-8 focus:ring-2 focus:ring-[#00189D] focus:border-transparent" required>
              </div>
              @error('price') 
                <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
              @enderror
            </div>

            <!-- Image -->
            <div class="col-span-2 md:col-span-1">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Image</label>
              <div class="flex items-center gap-4">
                @if($class->img)
                <div class="flex-shrink-0">
                  <img src="{{ asset('storage/'.$class->img) }}" alt="Current Class Image" class="h-20 w-20 rounded-lg object-cover">
                </div>
                @endif
                <div class="flex-1">
                  <input type="file" name="image" 
                         class="bg-transparent w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#00189D] focus:border-transparent">
                  @error('image') 
                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
                  @enderror
                  @if($class->img)
                  <div class="mt-2 flex items-center relative z-50">
                    <input type="checkbox" name="remove_image" id="remove_image" class="mr-2">
                    <label for="remove_image" class="text-sm text-gray-600 dark:text-gray-300 relative z-50">Remove current image</label>
                  </div>
                  @endif
                </div>
              </div>
            </div>
          </div>

          <div class="mt-8 flex justify-end gap-3 relative z-50">
            <button type="reset" class="bg-gray-200 text-[#081F5C] px-4 py-2 rounded-lg hover:bg-gray-300 transition">
              Reset
            </button>
            <button type="submit" class="bg-[#00189D] text-white px-4 py-2 rounded-lg hover:bg-[#0030C0] transition flex items-center">
              <i class="fas fa-save mr-2"></i> Update Class
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>

  <script>
    // Confirm before leaving page if form has changes
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.querySelector('form');
      let isDirty = false;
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
      
      Array.from(form.elements).forEach(element => {
        if (['input', 'textarea', 'select'].includes(element.tagName.toLowerCase())) {
          element.addEventListener('input', () => isDirty = true);
          element.addEventListener('change', () => isDirty = true);
        }
      });

      window.addEventListener('beforeunload', (e) => {
        if (isDirty) {
          e.preventDefault();
          e.returnValue = '';
        }
      });
    });
  </script>
</body>
</html>