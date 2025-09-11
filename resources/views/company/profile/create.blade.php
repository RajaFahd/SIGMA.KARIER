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
  <title>SIGMA-Company</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
  <div class="flex flex-col min-h-screen">
    <!-- Main Content -->
    <main class="flex-1 p-4 sm:p-6">
      <!-- Welcome Box -->
      <div class="bg-[#081F5C] dark:bg-gray-800 text-[#FEFCFF] rounded-lg p-4 sm:p-6 mb-6">
        <h3 class="text-lg sm:text-xl font-semibold">
          Hai, {{ $company->user->name ?? 'Company' }}!
        </h3>
        <p class="text-xs sm:text-sm mt-1">"Ready to set up your company profile?"</p>
      </div>

      <!-- Form Card -->
      <div class="w-full max-w-xl mx-auto bg-white dark:bg-gray-800 p-4 sm:p-6 rounded-lg shadow">
        <h2 class="text-xl sm:text-2xl font-bold mb-4">Create Company Profile</h2>
        
        <form action="{{ route('companies.storeProfile', $id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
          @csrf

          <div>
            <label for="name" class="block font-semibold">Company Name<span class="text-red-600">*</span></label>
            <input type="text" name="name" id="name"
              class="bg-transparent w-full border rounded px-3 py-2 text-sm sm:text-base"
              value="{{ old('name', $company->name ?? '') }}" 
              placeholder="Your Company Name" required>
          </div>

          <div>
            <label for="industry" class="block font-semibold">Industry<span class="text-red-600">*</span></label>
            <input type="text" name="industry" id="industry"
              class="bg-transparent w-full border rounded px-3 py-2 text-sm sm:text-base"
              value="{{ old('industry', $company->industry ?? '') }}" 
              placeholder="Your Industry" required>
          </div>

          <div>
            <label for="desc" class="block font-semibold">Description<span class="text-red-600">*</span></label>
            <textarea name="desc" id="desc"
              class="bg-transparent w-full border rounded px-3 py-2 text-sm sm:text-base"
              rows="3" placeholder="Describe your company" required>{{ old('desc', $company->desc ?? '') }}</textarea>
          </div>

          <div>
            <label for="address" class="block font-semibold">Address<span class="text-red-600">*</span></label>
            <textarea name="address" id="address"
              class="bg-transparent w-full border rounded px-3 py-2 text-sm sm:text-base"
              rows="2" placeholder="Company Address" required>{{ old('address', $company->address ?? '') }}</textarea>
          </div>

          <div>
            <label for="phone" class="block font-semibold">Phone<span class="text-red-600">*</span></label>
            <div class="flex rounded border overflow-hidden">
              <span class="px-3 py-2 bg-gray-100 text-gray-700 dark:bg-gray-950 dark:text-[#FEFCFF] text-sm sm:text-base whitespace-nowrap">+62</span>
              <input type="text" name="phone" id="phone"
                class="bg-transparent flex-1 px-3 py-2 outline-none text-sm sm:text-base"
                placeholder="81234567890" required
                pattern="^8[1-9][0-9]{6,11}$"
                title="Masukkan nomor HP Indonesia yang valid, contoh: 81234567890"
                >
            </div>
          </div>

          <div>
            <label for="website" class="block font-semibold">Website URL<span class="text-red-600">*</span></label>
            <input type="url" name="website" id="website"
              class="bg-transparent w-full border rounded px-3 py-2 text-sm sm:text-base"
              value="{{ old('website', $company->website ?? '') }}" 
              placeholder="https://yourcompany.com" required>
          </div>

          <div>
            <label for="img" class="block font-semibold">Company Logo
              <span class="text-xs text-gray-600 dark:text-gray-300">(max.2MB)</span>
            </label>
            <input type="file" name="img" id="img"
              class="w-full border rounded px-3 py-2 text-sm sm:text-base">
          </div>

          <button type="submit"
            class="w-full sm:w-auto bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-center text-sm sm:text-base">
            Save Profile
          </button>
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
