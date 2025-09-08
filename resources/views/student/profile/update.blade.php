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
        <!-- Main Content -->
        <main class="flex-1 p-6">
            <div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-4 lg:p-6 rounded-lg shadow mt-4 lg:mt-6">
                <h2 class="text-xl lg:text-2xl font-bold mb-4">Edit Student Profile</h2>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-3 lg:px-4 py-2 lg:py-3 rounded mb-4 text-sm lg:text-base">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('students.updateProfile', $student->id_student) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="full_name" class="block font-semibold text-sm lg:text-base">Full Name<span class="text-red-600">*</span></label>
                        <input type="text" name="full_name" id="full_name" class="w-full border rounded px-3 py-2 text-sm lg:text-base bg-transparent"
                               value="{{ old('full_name', $student->full_name) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="desc" class="block font-semibold text-sm lg:text-base">Description<span class="text-red-600">*</span></label>
                        <textarea name="desc" id="desc" class="w-full border rounded px-3 py-2 text-sm lg:text-base bg-transparent" rows="3" required>{{ old('desc', $student->desc) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="university" class="block font-semibold text-sm lg:text-base">University/School<span class="text-red-600">*</span></label>
                        <input type="text" name="university" id="university" class="w-full border rounded px-3 py-2 text-sm lg:text-base bg-transparent"
                               value="{{ old('university', $student->university) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="major" class="block font-semibold text-sm lg:text-base">Major<span class="text-red-600">*</span></label>
                        <input type="text" name="major" id="major" class="w-full border rounded px-3 py-2 text-sm lg:text-base bg-transparent"
                               value="{{ old('major', $student->major) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="phone" class="block font-semibold text-sm lg:text-base">Phone<span class="text-red-600">*</span></label>
                        <div class="flex rounded border overflow-hidden">
                            <span class="px-3 py-2 bg-gray-100 text-gray-700 dark:bg-gray-950 dark:text-gray-300 whitespace-nowrap text-sm lg:text-base">+62</span>
                            <input 
                                type="text" 
                                name="phone" 
                                id="phone" 
                                class="flex-1 px-3 py-2 outline-none text-sm lg:text-base bg-transparent" 
                                value="{{ old('phone', $student->phone) }}" 
                                required
                                pattern="^8[1-9][0-9]{6,11}$"
                                title="Masukkan nomor HP Indonesia yang valid, contoh: 81234567890"
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="address" class="block font-semibold text-sm lg:text-base">Address<span class="text-red-600">*</span></label>
                        <textarea name="address" id="address" class="w-full border rounded px-3 py-2 text-sm lg:text-base bg-transparent" rows="2" required>{{ old('address', $student->address) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="sosmed" class="block font-semibold text-sm lg:text-base">Link LinkedIn<span class="text-xs text-gray-600 dark:text-gray-300"> (Opsional)</span></label>
                        <input type="text" name="sosmed" id="sosmed" class="w-full border rounded px-3 py-2 text-sm lg:text-base bg-transparent"
                               value="{{ old('sosmed', $student->sosmed) }}">
                    </div>

                    <div class="mb-4">
                        <label for="experience" class="block font-semibold text-sm lg:text-base">Experience<span class="text-red-600">*</span></label>
                        <textarea name="experience" id="experience" class="w-full border rounded px-3 py-2 text-sm lg:text-base bg-transparent" rows="3" required>{{ old('experience', $student->experience) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="position" class="block font-semibold text-sm lg:text-base">Interest<span class="text-red-600">*</span></label>
                        <input type="text" name="position" id="position" class="w-full border rounded px-3 py-2 text-sm lg:text-base bg-transparent"
                            value="{{ old('position', $student->field->first()->position ?? '') }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="skill" class="block font-semibold text-sm lg:text-base">Skills<span class="text-red-600">*</span></label>
                        <textarea name="skill" id="skill" class="w-full border rounded px-3 py-2 text-sm lg:text-base bg-transparent" rows="3" required>{{ old('skill', $student->field->pluck('skill')->implode(', ')) }}</textarea>
                        <p class="text-xs text-gray-500 dark:text-gray-300 mt-1">Separate skills with commas (e.g., HTML, CSS, JavaScript)</p>
                    </div>

                    <div class="mb-4">
                        <label for="cv" class="block font-semibold text-sm lg:text-base">Upload CV<span class="text-xs text-gray-600 dark:text-gray-300"> (Opsional)</span></label>
                        <input type="file" name="cv" id="cv" class="w-full border rounded px-3 py-2 text-sm lg:text-base">
                        <p class="text-xs text-gray-500 dark:text-gray-300 mt-1">PDF, DOC, DOCX (Max: 5MB)</p>
                        @if ($student->cv)
                            <p class="text-xs lg:text-sm mt-1 text-gray-600 dark:text-gray-300">Current file: <a href="{{ asset('storage/' . $student->cv) }}" target="_blank" class="text-blue-500 dark:text-blue-300 underline">View CV</a></p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="portfolio" class="block font-semibold text-sm lg:text-base">Portfolio<span class="text-xs text-gray-600 dark:text-gray-300"> (Opsional)</span></label>
                        <input type="file" name="portfolio" id="portfolio" class="w-full border rounded px-3 py-2 text-sm lg:text-base">
                        <p class="text-xs text-gray-500 dark:text-gray-300 mt-1">PDF, DOC, DOCX (Max: 5MB)</p>
                        @if ($student->portfolio)
                            <p class="text-xs lg:text-sm mt-1 text-gray-600 dark:text-gray-300">Current file: <a href="{{ asset('storage/' . $student->portfolio) }}" target="_blank" class="text-blue-500 dark:text-blue-300 underline">View Portfolio</a></p>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="birth_date" class="block font-semibold text-sm lg:text-base">Birth Date<span class="text-red-600">*</span></label>
                        <input type="date" name="birth_date" id="birth_date" class="w-full border rounded px-3 py-2 text-sm lg:text-base bg-transparent"
                              value="{{ old('birth_date', \Carbon\Carbon::parse($student->birth_date)->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}">
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold text-sm lg:text-base mb-2">Gender<span class="text-red-600">*</span></label>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <label class="inline-flex items-center">
                                <input type="radio" name="gender" value="male" class="form-radio"
                                       {{ old('gender', $student->gender) == 'male' ? 'checked' : '' }}>
                                <span class="ml-2 text-sm lg:text-base">Male</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="gender" value="female" class="form-radio"
                                       {{ old('gender', $student->gender) == 'female' ? 'checked' : '' }}>
                                <span class="ml-2 text-sm lg:text-base">Female</span>
                            </label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="img" class="block font-semibold text-sm lg:text-base">Profile Picture<span class="text-xs text-gray-600 dark:text-gray-300"> (Opsional)</span></label>
                        <input type="file" name="img" id="img" class="w-full border rounded px-3 py-2 text-sm lg:text-base">
                        <p class="text-xs text-gray-500 dark:text-gray-300 mt-1">PNG, JPG, JPEG (Max: 2MB)</p>
                        @if ($student->img)
                            <div class="flex items-center mt-2">
                                <p class="text-xs lg:text-sm text-gray-600 dark:text-gray-300 mr-2">Current image:</p>
                                <img src="{{ asset('storage/' . $student->img) }}" alt="Profile" class="h-8 w-8 lg:h-12 lg:w-12 rounded-full">
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-between gap-3">
                        <a href="../profile" class="text-blue-600 dark:text-blue-300 text-sm lg:text-base text-center sm:text-left py-2">
                            ← Back to Profile
                        </a>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm lg:text-base">
                            Update Profile
                        </button>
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
        document.getElementById('cv').addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.size > 5 * 1024 * 1024) {
                alert("CV file size must be less than 5MB!");
                this.value = "";
            }
        });
        
        document.getElementById('portfolio').addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.size > 5 * 1024 * 1024) {
                alert("Portfolio file size must be less than 5MB!");
                this.value = "";
            }
        });
    </script>
</body>
</html>