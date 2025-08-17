<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
      body {
        font-family: 'Poppins', sans-serif;
      }
    </style>
    <title>SIGMA-Student</title>
</head>
<body class="bg-[#FEFCFF]">
    <div class="flex">
        <!-- Main Content -->
        <main class="flex-1 p-6">
            <!-- Welcome Box -->
            <div class="bg-[#081F5C] text-[#FEFCFF] rounded-lg p-6 mb-6">
                <h3 class="text-xl font-semibold">Hai, {{ $student->user->name ?? 'User' }}!</h3>
                <p class="text-sm mt-1">"Ready to start your journey with mentorship and internship from Sigma?"</p>
            </div>

            <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
              <h2 class="text-2xl font-bold mb-4">Create Student Profile</h2>
              <form action="{{ route('students.storeProfile', $id) }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <div class="mb-4">
                      <label for="full_name" class="block font-semibold">Full Name<span class="text-red-600">*</span></label>
                      <input type="text" name="full_name" id="full_name" class="w-full border rounded px-3 py-2" value="{{ old('full_name') }}" placeholder="Your Name..." required>
                  </div>
                  <div class="mb-4">
                      <label for="desc" class="block font-semibold">Description<span class="text-red-600">*</span></label>
                      <textarea name="desc" id="desc" class="w-full border rounded px-3 py-2" rows="3" placeholder="Explain who you are?" required>{{ old('desc') }}</textarea>
                  </div>
                  <div class="mb-4">
                      <label for="university" class="block font-semibold">University/School<span class="text-red-600">*</span></label>
                      <input type="text" name="university" id="university" class="w-full border rounded px-3 py-2" value="{{ old('university') }}" placeholder="Your University or School" required>
                  </div>
                  <div class="mb-4">
                      <label for="major" class="block font-semibold">Major<span class="text-red-600">*</span></label>
                      <input type="text" name="major" id="major" class="w-full border rounded px-3 py-2" value="{{ old('major') }}" placeholder="Your Major..." required>
                  </div>
                  <div class="mb-4">
                      <label for="phone" class="block font-semibold">Phone<span class="text-red-600">*</span></label>
                      <div class="flex rounded border overflow-hidden">
                          <span class="px-3 py-2 bg-gray-100 text-gray-700 whitespace-nowrap">+62</span>
                          <input 
                              type="text" 
                              name="phone" 
                              id="phone" 
                              class="flex-1 px-3 py-2 outline-none" 
                              placeholder="81234567890" 
                              required
                          >
                      </div>
                  </div>
                  <div class="mb-4">
                      <label for="address" class="block font-semibold">Address<span class="text-red-600">*</span></label>
                      <textarea name="address" id="address" class="w-full border rounded px-3 py-2" rows="2" placeholder="Your Domicile..." required>{{ old('address') }}</textarea>
                  </div>
                  <div class="mb-4">
                      <label for="sosmed" class="block font-semibold">Link LinkedIn</label>
                      <input type="text" name="sosmed" id="sosmed" class="w-full border rounded px-3 py-2" value="{{ old('sosmed') }}" placeholder="ex: https://www.linkedin.com/in/your-profile">
                  </div>
                  <div class="mb-4">
                      @php
                          $experience = "- Lorem ipsum 1...\n- Lorem ipsum 2...\n- Lorem ipsum 3...";
                      @endphp                    
                      <label for="experience" class="block font-semibold">
                          Experience<span class="text-red-600">*</span>
                      </label>
                      <textarea 
                          name="experience" 
                          id="experience" 
                          class="w-full border rounded px-3 py-2" 
                          rows="3"
                          placeholder="{{ $experience }}" 
                          required
                      >{{ old('experience') }}</textarea>
                  </div>
                  <div class="mb-4">
                      <label for="position" class="block font-semibold">Interest<span class="text-red-600">*</span></label>
                      <input type="text" name="position" id="position" class="w-full border rounded px-3 py-2" value="{{ old('position') }}" placeholder="ex: Human Resource" required>
                  </div>
                  
                  <div class="mb-4">
                      <label for="skill" class="block font-semibold">Skills<span class="text-red-600">*</span></label>
                      <textarea name="skill" id="skill" class="w-full border rounded px-3 py-2" rows="3" placeholder="ex: Time Management, Ms.Word, Python, etc." required>{{ old('skill') }}</textarea>
                  </div>
                  <div class="mb-4">
                      <label for="cv" class="block font-semibold">Upload CV</label>
                      <input type="file" name="cv" id="cv" class="w-full border rounded px-3 py-2">
                  </div>
                  <div class="mb-4">
                      <label for="portfolio" class="block font-semibold">Portfolio</label>
                      <input type="file" name="portfolio" id="portfolio" class="w-full border rounded px-3 py-2">
                  </div>
                  <div class="mb-4">
                      <label for="birth_date" class="block font-semibold">Birth Date<span class="text-red-600">*</span></label>
                      <input type="date" name="birth_date" id="birth_date" class="w-full border rounded px-3 py-2" value="{{ old('birth_date') }}">
                  </div>
                  <div class="mb-4">
                      <label class="block font-semibold mb-1">Gender<span class="text-red-600">*</span></label>
                      <div class="flex gap-4">
                          <label class="inline-flex items-center">
                              <input type="radio" name="gender" value="male" class="form-radio" {{ old('gender') == 'male' ? 'checked' : '' }}>
                              <span class="ml-2">Male</span>
                          </label>
                          <label class="inline-flex items-center">
                              <input type="radio" name="gender" value="female" class="form-radio" {{ old('gender') == 'female' ? 'checked' : '' }}>
                              <span class="ml-2">Female</span>
                          </label>
                      </div>
                  </div>
                  <div class="mb-4">
                      <label for="img" class="block font-semibold">Profile Picture</label>
                      <input type="file" name="img" id="img" class="w-full border rounded px-3 py-2">
                  </div>
                  <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                      Save Profile
                  </button>
              </form>
            </div>
        </main>
    </div>
</body>
</html>