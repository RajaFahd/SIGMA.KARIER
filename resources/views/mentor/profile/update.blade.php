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
    <title>SIGMA-Mentor</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    <div class="flex">
        <!-- Main Content -->
        <main class="flex-1 p-6">
            <!-- Welcome Box -->
            <div class="bg-[#081F5C] dark:bg-gray-800 text-[#FEFCFF] rounded-lg p-6 mb-6">
                <h3 class="text-xl font-semibold">Hai, {{ $mentor->full_name ?? 'Mentor' }}!</h3>
                <p class="text-sm mt-1">"Update your profile information here"</p>
            </div>

            <div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
              <h2 class="text-2xl font-bold mb-4">Edit Mentor Profile</h2>
              
              <form action="{{ route('mentors.updateProfile', $mentor->id_mentor) }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')

                  <div class="mb-4">
                      <label for="full_name" class="block font-semibold">Name<span class="text-red-600">*</span></label>
                      <input type="text" name="full_name" id="full_name" class="bg-transparent w-full border rounded px-3 py-2" 
                             value="{{ old('full_name', $mentor->full_name ?? '') }}" placeholder="Your Name" required>
                  </div>
                  
                  <div class="mb-4">
                      <label for="expertise" class="block font-semibold">Expertise<span class="text-red-600">*</span></label>
                      <textarea name="expertise" id="expertise" class="bg-transparent w-full border rounded px-3 py-2" rows="3" placeholder="Describe your expertise" required>{{ old('expertise', $mentor->expertise ?? '') }}</textarea>
                  </div>
                  
                  <div class="mb-4">
                      <label for="bio" class="block font-semibold">Bio<span class="text-red-600">*</span></label>
                      <textarea name="bio" id="bio" class="bg-transparent w-full border rounded px-3 py-2" rows="2" placeholder="Describe who you are..." required>{{ old('bio', $mentor->bio ?? '') }}</textarea>
                  </div>
                  
                  <div class="mb-4">
                      <label for="phone" class="block font-semibold">Phone<span class="text-red-600">*</span></label>
                      <div class="flex rounded border overflow-hidden">
                          <span class="px-3 py-2 bg-gray-100 text-gray-700 dark:bg-gray-950 dark:text-gray-300 whitespace-nowrap">+62</span>
                          <input 
                              type="text" 
                              name="phone" 
                              id="phone" 
                              class="bg-transparent flex-1 px-3 py-2 outline-none" 
                              placeholder="81234567890"
                              value="{{ old('phone', $mentor->phone ?? '') }}" 
                              required
                              pattern="^8[1-9][0-9]{6,11}$"
                              title="Masukkan nomor HP Indonesia yang valid, contoh: 81234567890"
                          >
                      </div>
                  </div>
                  
                  <div class="mb-4">
                      <label for="img" class="block font-semibold">Profile Picture<span class="text-xs text-gray-600 dark:text-gray-300">(max.2MB)</span></label>
                      @if($mentor->img)
                          <div class="mb-2">
                              <img src="{{ asset('storage/profile_images/' . $mentor->img) }}" alt="Profile" class="w-24 h-24 object-cover rounded">
                          </div>
                      @endif
                      <input type="file" name="img" id="img" class="bg-transparent w-full border rounded px-3 py-2">
                  </div>
                  <div class="flex justify-between">
                      <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                          Update Profile
                      </button>
                      <a href="{{ route('mentors.showProfile', $mentor->id_mentor) }}" 
                         class="text-blue-500 text-sm my-auto"><-Back to Profile</a>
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
