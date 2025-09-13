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
        <div class="container mx-auto p-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                <h2 class="text-xl font-bold mb-6">{{ isset($class) ? 'Edit' : 'Create' }} Class</h2>

                <form method="POST" 
                      action="{{ isset($class) ? route('admin.classes.update', ['id' => $admin->id_admin, 'id_class' => $class->id_class]) : route('admin.classes.store', ['id' => $admin->id_admin]) }}" 
                      enctype="multipart/form-data">
                    @csrf
                    @if(isset($class)) @method('PUT') @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-50">
                        <!-- Title -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Title*</label>
                            <input type="text" name="title" value="{{ old('title', $class->title ?? '') }}" 
                                   class="bg-transparent w-full border rounded-lg px-3 py-2" required>
                            @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            <p class="text-xs text-gray-500 dark:text-gray-300 mt-1">Title akan otomatis mengandung kode class</p>
                        </div>

                        <!-- Description -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                            <textarea name="description" rows="3" 
                                      class="bg-transparent w-full border rounded-lg px-3 py-2">{{ old('description', $class->description ?? '') }}</textarea>
                            @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Price -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Price*</label>
                            <input type="number" name="price" value="{{ old('price', $class->price ?? 0) }}" 
                                   class="bg-transparent w-full border rounded-lg px-3 py-2" required>
                            @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Image -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Image</label>
                            <input type="file" name="image" class="bg-transparent w-full border rounded-lg px-3 py-2">
                            @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            @if(isset($class) && $class->img)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$class->img) }}" alt="Current Image" class="h-20">
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3 relative z-50">
                        <a href="{{ route('admin.classes.index', ['id' => $admin->id_admin]) }}" 
                           class="bg-gray-200 text-[#081F5C] px-4 py-2 rounded-lg">
                            Cancel
                        </a>
                        <button type="submit" class="bg-[#00189D] dark:bg-blue-500 text-white px-4 py-2 rounded-lg">
                            {{ isset($class) ? 'Update' : 'Create' }} Class
                        </button>
                    </div>
                </form>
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