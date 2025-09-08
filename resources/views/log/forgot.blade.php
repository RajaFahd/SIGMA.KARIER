<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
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
    .eye-icon {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
    }
  </style>
  <title>SIGMA - Forgot Password</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    @include('template.navbar')

    <section class="min-h-screen flex items-center justify-center pb-24 px-4 text-[#081F5C]">
      <div class="max-w-md w-full bg-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF] rounded-2xl shadow-lg dark:shadow-gray-600 p-8">
        <h1 class="text-2xl font-bold mb-6 text-center">Forgot Password</h1>

        {{-- Alert Success/Error --}}
        @if(session('success'))
          <div id="alert" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
          </div>
        @elseif(session('error'))
          <div id="alert" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
          </div>
        @endif

        <form method="POST" action="{{ url('/forgot-password') }}">
          @csrf
          <div class="mb-4">
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" id="email" placeholder="example@gmail.com" required
              class="w-full px-4 py-2 border-b-2 border-[#081F5C] bg-transparent dark:border-[#FEFCFF] rounded-md focus:outline-none" />
          </div>

          <button type="submit"
            class="w-full bg-[#081F5C] text-white font-semibold py-2 px-4 rounded-md hover:bg-[#051133] dark:bg-blue-500 dark:hover:bg-blue-700 transition duration-300">
            Send Reset Link
          </button>
        </form>

        <p class="text-sm mt-4 text-center">
          Remember your password? <a href="{{ route('login') }}" class="text-blue-500 dark:text-blue-300 underline">Sign In</a>
        </p>
      </div>
    </section>

    <script>
      const html = document.documentElement;
          
      // Cek preferensi user di localStorage
      if (localStorage.getItem("theme") === "dark") {
        html.classList.add("dark");
      } else {
        html.classList.remove("dark");
      }
      // Hide alert after 3 seconds
      setTimeout(() => {
        const alert = document.getElementById('alert');
        if(alert) alert.style.display = 'none';
      }, 3000);
    </script>
</body>
</html>
