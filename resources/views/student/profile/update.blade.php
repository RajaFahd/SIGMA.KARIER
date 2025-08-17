<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
            @include('student.template.navbar')
            <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow mt-6">
              <h2 class="text-2xl font-bold mb-4">Edit Student Profile</h2>
              @if ($errors->any())
                  <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                      <ul>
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
                      <label for="full_name" class="block font-semibold">Full Name<span class="text-red-600">*</span></label>
                      <input type="text" name="full_name" id="full_name" class="w-full border rounded px-3 py-2"
                             value="{{ old('full_name', $student->full_name) }}" required>
                  </div>
              
                  <div class="mb-4">
                      <label for="desc" class="block font-semibold">Description<span class="text-red-600">*</span></label>
                      <textarea name="desc" id="desc" class="w-full border rounded px-3 py-2" rows="3" required>{{ old('desc', $student->desc) }}</textarea>
                  </div>
              
                  <div class="mb-4">
                      <label for="university" class="block font-semibold">University/School<span class="text-red-600">*</span></label>
                      <input type="text" name="university" id="university" class="w-full border rounded px-3 py-2"
                             value="{{ old('university', $student->university) }}" required>
                  </div>
              
                  <div class="mb-4">
                      <label for="major" class="block font-semibold">Major<span class="text-red-600">*</span></label>
                      <input type="text" name="major" id="major" class="w-full border rounded px-3 py-2"
                             value="{{ old('major', $student->major) }}" required>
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
                              value="{{ old('phone', $student->phone) }}" 
                              required
                          >
                      </div>
                  </div>
              
                  <div class="mb-4">
                      <label for="address" class="block font-semibold">Address<span class="text-red-600">*</span></label>
                      <textarea name="address" id="address" class="w-full border rounded px-3 py-2" rows="2" required>{{ old('address', $student->address) }}</textarea>
                  </div>
              
                  <div class="mb-4">
                      <label for="sosmed" class="block font-semibold">Link LinkedIn</label>
                      <input type="text" name="sosmed" id="sosmed" class="w-full border rounded px-3 py-2"
                             value="{{ old('sosmed', $student->sosmed) }}">
                  </div>
              
                  <div class="mb-4">
                      <label for="experience" class="block font-semibold">Experience<span class="text-red-600">*</span></label>
                      <textarea name="experience" id="experience" class="w-full border rounded px-3 py-2" rows="3" required>{{ old('experience', $student->experience) }}</textarea>
                  </div>
                  <div class="mb-4">
                      <label for="position" class="block font-semibold">Interest<span class="text-red-600">*</span></label>
                      <input type="text" name="position" id="position" class="w-full border rounded px-3 py-2"
                          value="{{ old('position', $student->field->first()->position ?? '') }}" required>
                  </div>
                  
                  <div class="mb-4">
                      <label for="skill" class="block font-semibold">Skills<span class="text-red-600">*</span></label>
                      <textarea name="skill" id="skill" class="w-full border rounded px-3 py-2" rows="3" required>{{ old('skill', $student->field->pluck('skill')->implode(', ')) }}</textarea>
                  </div>
                  <div class="mb-4">
                      <label for="cv" class="block font-semibold">Upload CV</label>
                      <input type="file" name="cv" id="cv" class="w-full border rounded px-3 py-2">
                      @if ($student->cv)
                          <p class="text-sm mt-1 text-gray-600">Current file: <a href="{{ asset('storage/cvs/' . $student->cv) }}" target="_blank" class="text-blue-500 underline">View CV</a></p>
                      @endif
                  </div>
              
                  <div class="mb-4">
                      <label for="portfolio" class="block font-semibold">Portfolio</label>
                      <input type="file" name="portfolio" id="portfolio" class="w-full border rounded px-3 py-2">
                      @if ($student->portfolio)
                          <p class="text-sm mt-1 text-gray-600">Current file: <a href="{{ asset('storage/portfolios/' . $student->portfolio) }}" target="_blank" class="text-blue-500 underline">View Portfolio</a></p>
                      @endif
                  </div>
              
                  <div class="mb-4">
                      <label for="birth_date" class="block font-semibold">Birth Date<span class="text-red-600">*</span></label>
                      <input type="date" name="birth_date" id="birth_date" class="w-full border rounded px-3 py-2"
                            value="{{ old('birth_date', \Carbon\Carbon::parse($student->birth_date)->format('Y-m-d')) }}">
                  </div>
              
                  <div class="mb-4">
                      <label class="block font-semibold mb-1">Gender<span class="text-red-600">*</span></label>
                      <div class="flex gap-4">
                          <label class="inline-flex items-center">
                              <input type="radio" name="gender" value="male" class="form-radio"
                                     {{ old('gender', $student->gender) == 'male' ? 'checked' : '' }}>
                              <span class="ml-2">Male</span>
                          </label>
                          <label class="inline-flex items-center">
                              <input type="radio" name="gender" value="female" class="form-radio"
                                     {{ old('gender', $student->gender) == 'female' ? 'checked' : '' }}>
                              <span class="ml-2">Female</span>
                          </label>
                      </div>
                  </div>
              
                  <div class="mb-4">
                      <label for="img" class="block font-semibold">Profile Picture</label>
                      <input type="file" name="img" id="img" class="w-full border rounded px-3 py-2">
                      @if ($student->img)
                          <p class="text-sm mt-1 text-gray-600">Current image: <img src="{{ asset('storage/' . $student->img) }}" alt="Profile" class="h-12 w-12 rounded-full inline-block ml-2"></p>
                      @endif
                  </div>
                  <div class="flex justify-between">
                      <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                          Update Profile
                      </button>
                      <a href="../profile" class="text-blue-600 text-sm my-auto"><-Back to Profile</a>
                  </div>
              </form>
            </div>
        </main>
    </div>
</body>
</html>