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
  <title>SIGMA - Sign In</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    @include('template.navbar')
    @if (session('success'))
        <div class="m-4 rounded-lg bg-green-100 border border-green-400 text-green-700 px-4 py-3">
            <strong class="font-bold">Berhasil! 🎉</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="m-4 rounded-lg bg-red-100 border border-red-400 text-red-700 px-4 py-3">
            <strong class="font-bold">Gagal! 😢</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    <section class="min-h-screen flex items-center justify-center pb-24 px-4 text-[#081F5C]">
      <div class="max-w-md w-full bg-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF] rounded-2xl shadow-lg dark:shadow-gray-600 p-8">
        <h1 class="text-3xl font-bold mb-6 text-center">Sign In to SIGMA</h1>
        <form method="POST" action="" onsubmit="return validateForm()">
          @csrf

          <div class="mb-4">
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" id="email" placeholder="example@gmail.com" required
              class="w-full px-4 py-2 border-b-2 border-[#081F5C] bg-transparent dark:border-[#FEFCFF] rounded-md focus:outline-none" />
          </div>

          <!-- Password -->
          <div class="mb-4 relative">
            <label for="password" class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" id="password" placeholder="Your password" required class="w-full px-4 py-2 border-b-2 border-[#081F5C] rounded-md focus:outline-none pr-12 bg-transparent dark:border-[#FEFCFF]" oninput="checkPasswordMatch()"/>
            <button type="button" id="togglePassword" class="absolute top-1/2 right-3 transform -translate-y-1/2 text-[#081F5C] dark:text-[#FEFCFF] focus:outline-none">
              <i class="fa-solid fa-eye-slash" id="iconPassword"></i>
            </button>
          </div>

          <button type="submit"
            class="w-full bg-[#081F5C] text-[#FEFCFF] font-semibold py-2 px-4 rounded-md hover:bg-[#051133] dark:bg-blue-500 dark:hover:bg-blue-700 transition duration-300">
            Sign In
          </button>
        </form>
        <p class="text-sm mt-4 text-center">don't have an account yet? <a href="{{ route('signup') }}" class="text-blue-500 dark:text-blue-300 underline">Sign Up</a></p>
        <p class="text-sm mt-2 text-center"><a href="{{ route('password.request') }}" class="text-blue-500 dark:text-blue-300 underline">Forgot password?</a></p>
      </div>
    </section>
    @if($errors->any())
        <script>
            alert("{{ $errors->first() }}");
        </script>
    @endif
    <script>
      const html = document.documentElement;
          
      // Cek preferensi user di localStorage
      if (localStorage.getItem("theme") === "dark") {
        html.classList.add("dark");
      } else {
        html.classList.remove("dark");
      }
      setTimeout(() => {
          const alert = document.getElementById('successAlert');
          if (alert) {
              alert.style.transition = 'opacity 0.3s ease';
              alert.style.opacity = '0';
              setTimeout(() => alert.remove(), 300);
          }
      }, 3000);
      // Toggle show/hide password
      const togglePassword = document.getElementById('togglePassword');
      const passwordInput = document.getElementById('password');
      const iconPassword = document.getElementById('iconPassword');

      togglePassword.addEventListener('click', () => {
        const isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        iconPassword.classList.toggle('fa-eye-slash', !isHidden);
        iconPassword.classList.toggle('fa-eye', isHidden);
      });

      const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
      const confirmPasswordInput = document.getElementById('confirm-password');
      const iconConfirm = document.getElementById('iconConfirmPassword');

      toggleConfirmPassword.addEventListener('click', () => {
        const isHidden = confirmPasswordInput.type === 'password';
        confirmPasswordInput.type = isHidden ? 'text' : 'password';
        iconConfirm.classList.toggle('fa-eye-slash', !isHidden);
        iconConfirm.classList.toggle('fa-eye', isHidden);
      });
    </script>
</body>
</html>
