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
          <h1 class="text-2xl font-bold mb-4">Student Detail</h1>

          <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <div class="flex flex-col md:flex-row items-start gap-6">

              {{-- FOTO PROFILE --}}
              @if($student->img)
                <img src="{{ asset('storage/'.$student->img) }}" 
                     alt="Profile" 
                     class="w-32 h-32 md:w-40 md:h-40 rounded-xl object-cover mx-auto md:mx-0">
              @else
                <div class="w-32 h-32 md:w-40 md:h-40 bg-gray-100 flex items-center justify-center rounded-xl text-gray-500 mx-auto md:mx-0">
                  No Image
                </div>
              @endif

              {{-- DETAIL --}}
              <div class="space-y-3 w-full">
                <p><strong>Full Name:</strong> {{ $student->full_name }}</p>
                <p><strong>ID:</strong> {{ $student->id_student }}</p>
                <p><strong>User ID:</strong> {{ $student->id_user }}</p>
                <p><strong>Email:</strong> {{ $student->user->email ?? '-' }}</p>
                <p><strong>University:</strong> {{ $student->university }}</p>
                <p><strong>Major:</strong> {{ $student->major }}</p>
                <p><strong>Phone:</strong> (+62){{ $student->phone }}</p>
                <p><strong>Gender:</strong> {{ ucfirst($student->gender) }}</p>
                <p><strong>Birth Date:</strong> {{ $student->birth_date }}</p>
                <p>
                  <strong>Membership:</strong>
                  <span class="px-2 py-1 rounded text-sm {{ $student->membership ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $student->membership ? 'Member' : 'Non-member' }}
                  </span>
                </p>
                <p><strong>Experience:</strong><br>{{ $student->experience }}</p>
                <p><strong>Address:</strong><br>{{ $student->address }}</p>
                <p><strong>Social Media:</strong> {{ $student->sosmed }}</p>
                @if ($student->cv)
                  <p><strong>CV:</strong> 
                    <a href="{{ asset('storage/'.$student->cv) }}" class="text-blue-500 underline" target="_blank">View</a>
                  </p>
                @endif
                @if ($student->portfolio)
                  <p><strong>Portfolio:</strong> 
                    <a href="{{ asset('storage/'.$student->portfolio) }}" class="text-blue-500 underline" target="_blank">View</a>
                  </p>
                @endif
              </div>
            </div>

            {{-- Back button --}}
            <div class="mt-6 text-center md:text-left">
              <a href="{{ route('admin.students.index', ['id' => $admin->id_admin]) }}" 
                 class="relative z-50 text-sm text-[#00189D] dark:text-blue-500 hover:underline">← Back to list</a>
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
