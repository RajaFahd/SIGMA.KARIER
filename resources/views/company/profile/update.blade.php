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
    <title>SIGMA-Company</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    <div class="flex">
        <!-- Main Content -->
        <main class="flex-1 p-6">
          <div class="max-w-xl w-full bg-white dark:bg-gray-800 mx-auto p-6 rounded-lg shadow mt-6">
            <h2 class="text-2xl font-bold mb-4">Edit Company Profile</h2>
          
            @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
              <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
            @endif
          
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm">
              {{ session('success') }}
            </div>
            @endif
          
            <form action="{{ route('companies.updateProfile', $company->id_company) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
              @csrf
              @method('PUT')
          
              <div>
                <label for="name" class="block font-semibold">Company Name<span class="text-red-600">*</span></label>
                <input type="text" name="name" id="name" class="bg-transparent w-full border rounded px-3 py-2"
                  value="{{ old('name', $company->name) }}" required>
              </div>
          
              <div>
                <label for="industry" class="block font-semibold">Industry<span class="text-red-600">*</span></label>
                <input type="text" name="industry" id="industry" class="bg-transparent w-full border rounded px-3 py-2"
                  value="{{ old('industry', $company->industry) }}" required>
              </div>
          
              <div>
                <label for="desc" class="block font-semibold">Description<span class="text-red-600">*</span></label>
                <textarea name="desc" id="desc" class="bg-transparent w-full border rounded px-3 py-2" rows="3" required>{{ old('desc', $company->desc) }}</textarea>
              </div>
          
              <div>
                <label for="address" class="block font-semibold">Address<span class="text-red-600">*</span></label>
                <textarea name="address" id="address" class="bg-transparent w-full border rounded px-3 py-2" rows="2" required>{{ old('address', $company->address) }}</textarea>
              </div>
          
              <div>
                <label for="phone" class="block font-semibold">Phone<span class="text-red-600">*</span></label>
                <div class="flex rounded border overflow-hidden">
                  <span class="px-3 py-2 bg-gray-100 text-gray-700 dark:bg-gray-950 dark:text-[#FEFCFF] whitespace-nowrap">+62</span>
                  <input type="text" name="phone" id="phone" class="bg-transparent flex-1 px-3 py-2 outline-none"
                    value="{{ old('phone', $company->phone) }}" required
                    pattern="^8[1-9][0-9]{6,11}$"
                    title="Masukkan nomor HP Indonesia yang valid, contoh: 81234567890"
                    >
                </div>
              </div>
          
              <div>
                <label for="website" class="block font-semibold">Website URL<span class="text-red-600">*</span></label>
                <input type="url" name="website" id="website" class="bg-transparent w-full border rounded px-3 py-2"
                  value="{{ old('website', $company->website) }}" required>
              </div>
          
              <div>
                <label for="img" class="block font-semibold">Company Logo<span class="text-xs text-gray-600 dark:text-gray-300">(max.2MB)</span></label>
                <input type="file" name="img" id="img" class="bg-transparent w-full border rounded px-3 py-2">
                @if ($company->img)
                <p class="text-sm mt-1 text-gray-600">Current logo:
                  <img src="{{ asset('storage/' . $company->img) }}" alt="Company Logo"
                    class="h-12 w-12 rounded-full inline-block ml-2">
                </p>
                @endif
              </div>
          
              <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <button type="submit"
                  class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-center">
                  Update Profile
                </button>
                <a href="{{ route('companies.showProfile', $company->id_company) }}" class="text-blue-600 dark:text-blue-300 text-sm text-center">
                  ← Back to Profile
                </a>
              </div>
            </form>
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
      document.getElementById('img').addEventListener('change', function () {
          const file = this.files[0];
          if (file && file.size > 2 * 1024 * 1024) { // 2MB
              alert("File size must be less than 2MB!");
              this.value = ""; // reset input
          }
      });
    </script>
</body>
</html>