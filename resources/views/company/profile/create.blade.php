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
    <title>SIGMA-Company</title>
</head>
<body class="bg-[#FEFCFF]">
    <div class="flex">
        <!-- Main Content -->
        <main class="flex-1 p-6">
            <!-- Welcome Box -->
            <div class="bg-[#081F5C] text-[#FEFCFF] rounded-lg p-6 mb-6">
                <h3 class="text-xl font-semibold">Hai, {{ $company->user->name ?? 'Company' }}!</h3>
                <p class="text-sm mt-1">"Ready to set up your company profile?"</p>
            </div>

            <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
              <h2 class="text-2xl font-bold mb-4">Create Company Profile</h2>
              <form action="{{ route('companies.storeProfile', $id) }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <div class="mb-4">
                      <label for="name" class="block font-semibold">Company Name<span class="text-red-600">*</span></label>
                      <input type="text" name="name" id="name" class="w-full border rounded px-3 py-2" value="{{ old('name', $company->name ?? '') }}" placeholder="Your Company Name" required>
                  </div>
                  
                  <div class="mb-4">
                      <label for="industry" class="block font-semibold">Industry<span class="text-red-600">*</span></label>
                      <input type="text" name="industry" id="industry" class="w-full border rounded px-3 py-2" value="{{ old('industry', $company->industry ?? '') }}" placeholder="Your Industry" required>
                  </div>
                  
                  <div class="mb-4">
                      <label for="desc" class="block font-semibold">Description<span class="text-red-600">*</span></label>
                      <textarea name="desc" id="desc" class="w-full border rounded px-3 py-2" rows="3" placeholder="Describe your company" required>{{ old('desc', $company->desc ?? '') }}</textarea>
                  </div>
                  
                  <div class="mb-4">
                      <label for="address" class="block font-semibold">Address<span class="text-red-600">*</span></label>
                      <textarea name="address" id="address" class="w-full border rounded px-3 py-2" rows="2" placeholder="Company Address" required>{{ old('address', $company->address ?? '') }}</textarea>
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
                      <label for="website" class="block font-semibold">Website URL<span class="text-red-600">*</span></label>
                      <input type="url" name="website" id="website" class="w-full border rounded px-3 py-2" value="{{ old('website', $company->website ?? '') }}" placeholder="https://yourcompany.com" required>
                  </div>
                  
                  <div class="mb-4">
                      <label for="img" class="block font-semibold">Company Logo</label>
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