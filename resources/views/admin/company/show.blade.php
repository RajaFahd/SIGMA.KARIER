<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SIGMA-Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="icon" href="{{ asset('logo/logo_s.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class', // aktifkan dark mode berbasis class
      }
    </script>
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
  <div class="flex">
    @include('admin.template.sidebar')

    <main class="flex-1 pb-6 ml-0 lg:ml-64">
      <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Company Detail</h1>
      
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
          <!-- Container responsif -->
          <div class="flex flex-col md:flex-row items-start gap-6">
            
            <!-- Logo / Image -->
            @if($company->img)
              <img src="{{ asset('storage/'.$company->img) }}" 
                   alt="Logo" 
                   class="w-full sm:w-40 h-40 rounded-xl object-cover">
            @else
              <div class="w-full sm:w-40 h-40 bg-gray-100 flex items-center justify-center rounded-xl text-gray-500">
                No Image
              </div>
            @endif
      
            <!-- Detail Text -->
            <div class="space-y-2 w-full">
              <p><strong>Name:</strong> {{ $company->name }}</p>
              <p><strong>Company ID:</strong> {{ $company->id_company }}</p>
              <p><strong>User ID:</strong> {{ $company->id_user }}</p>
              <p><strong>Email:</strong> {{ $company->user->email ?? '-' }}</p>
              <p><strong>Phone:</strong> (+62){{ $company->phone }}</p>
              <p><strong>Industry:</strong> {{ $company->industry }}</p>
              <p><strong>Address:</strong><br>{{ $company->address }}</p>
              <p><strong>Website:</strong> 
                <a href="{{ $company->website }}" 
                   class="text-blue-500 underline break-words" 
                   target="_blank">
                  {{ $company->website }}
                </a>
              </p>
              <p><strong>Status:</strong>
                <span class="px-2 py-1 rounded text-sm 
                  {{ $company->status === 'verified' 
                      ? 'bg-green-100 text-green-800' 
                      : 'bg-yellow-100 text-yellow-800' }}">
                  {{ ucfirst($company->status) }}
                </span>
              </p>
              <p><strong>Description:</strong><br>{{ $company->desc }}</p>
            </div>
          </div>
      
          <!-- Back Button -->
          <div class="mt-6">
            <a href="{{ route('admin.companies.index', ['id' => $admin->id_admin]) }}" 
               class="text-sm text-[#00189D] dark:text-blue-500 hover:underline relative z-50">
              ← Back to list
            </a>
          </div>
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
