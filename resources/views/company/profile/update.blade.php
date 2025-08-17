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
    <title>SIGMA-Company</title>
</head>
<body class="bg-[#FEFCFF]">
    <div class="flex">
        <!-- Main Content -->
        <main class="flex-1 p-6">
            @include('company.template.navbar')
            <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow mt-6">
              <h2 class="text-2xl font-bold mb-4">Edit Company Profile</h2>
              @if ($errors->any())
                  <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                      <ul>
                          @foreach ($errors->all() as $error)
                              <li>{{ $error }}</li>
                          @endforeach
                      </ul>
                  </div>
              @endif
              
              @if(session('success'))
                  <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                      {{ session('success') }}
                  </div>
              @endif
              
              <form action="{{ route('companies.updateProfile', $company->id_company) }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')
              
                  <div class="mb-4">
                      <label for="name" class="block font-semibold">Company Name<span class="text-red-600">*</span></label>
                      <input type="text" name="name" id="name" class="w-full border rounded px-3 py-2"
                             value="{{ old('name', $company->name) }}" required>
                  </div>
              
                  <div class="mb-4">
                      <label for="industry" class="block font-semibold">Industry<span class="text-red-600">*</span></label>
                      <input type="text" name="industry" id="industry" class="w-full border rounded px-3 py-2"
                             value="{{ old('industry', $company->industry) }}" required>
                  </div>
              
                  <div class="mb-4">
                      <label for="desc" class="block font-semibold">Description<span class="text-red-600">*</span></label>
                      <textarea name="desc" id="desc" class="w-full border rounded px-3 py-2" rows="3" required>{{ old('desc', $company->desc) }}</textarea>
                  </div>
              
                  <div class="mb-4">
                      <label for="address" class="block font-semibold">Address<span class="text-red-600">*</span></label>
                      <textarea name="address" id="address" class="w-full border rounded px-3 py-2" rows="2" required>{{ old('address', $company->address) }}</textarea>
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
                              value="{{ old('phone', $company->phone) }}" 
                              required
                          >
                      </div>
                  </div>
                  <div class="mb-4">
                      <label for="website" class="block font-semibold">Website URL<span class="text-red-600">*</span></label>
                      <input type="url" name="website" id="website" class="w-full border rounded px-3 py-2"
                             value="{{ old('website', $company->website) }}" required>
                  </div>
              
                  <div class="mb-4">
                      <label for="img" class="block font-semibold">Company Logo</label>
                      <input type="file" name="img" id="img" class="w-full border rounded px-3 py-2">
                      @if ($company->img)
                          <p class="text-sm mt-1 text-gray-600">Current logo: 
                              <img src="{{ asset('storage/profile_images/' . $company->img) }}" 
                                   alt="Company Logo" 
                                   class="h-12 w-12 rounded-full inline-block ml-2">
                          </p>
                      @endif
                  </div>
              
                  <div class="flex justify-between">
                      <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                          Update Profile
                      </button>
                      <a href="{{ route('companies.showProfile', $company->id_company) }}" 
                         class="text-blue-600 text-sm my-auto"><-Back to Profile</a>
                  </div>
              </form>
            </div>
        </main>
    </div>
</body>
</html>