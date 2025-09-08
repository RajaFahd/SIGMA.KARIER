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
  <title>SIGMA - Sign Up</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    @include('template.navbar')
    <section class="min-h-screen flex items-center justify-center pb-24 px-4 text-[#081F5C]">
      <div class="max-w-md w-full bg-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF] rounded-2xl shadow-lg dark:shadow-gray-600 p-8">
        <h1 class="text-3xl font-bold mb-6 text-center">Sign Up to SIGMA</h1>
        <form method="POST" action="signup" onsubmit="return validateForm()">
          @csrf

          <div class="mb-4">
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" id="email" placeholder="example@gmail.com" required
              class="w-full px-4 py-2 border-b-2 border-[#081F5C] bg-transparent dark:border-[#FEFCFF] rounded-md focus:outline-none" />
            @error('email')
                <span class="text-red-500 text-sm mt-1 block">
                    {{ $message }} <!-- Akan menampilkan "Email sudah terdaftar" -->
                </span>
            @enderror
          </div>

          <!-- Password -->
          <div class="mb-4 relative">
            <label for="password" class="block text-sm font-medium mb-1">Password</label>
            <div class="relative flex items-center">
              <input type="password" name="password" id="password" placeholder="Your password" required
                class="w-full px-4 py-2 border-b-2 border-[#081F5C] bg-transparent dark:border-[#FEFCFF] rounded-md focus:outline-none pr-12"
                oninput="checkPasswordMatch(); validatePasswordRules();" />
              <button type="button" id="togglePassword" class="absolute right-3 flex items-center text-[#081F5C] dark:text-[#FEFCFF] focus:outline-none h-full">
                <i class="fa-solid fa-eye-slash" id="iconPassword"></i>
              </button>
            </div>

            <!-- Checklist Rules -->
            <div id="passwordRules" class="mt-2 text-xs">
              <p id="ruleLength" class="text-red-500">❌ Minimal 8 karakter</p>
              <p id="ruleUpper" class="text-red-500">❌ Minimal 1 huruf besar (A-Z)</p>
              <p id="ruleLower" class="text-red-500">❌ Minimal 1 huruf kecil (a-z)</p>
              <p id="ruleSpecial" class="text-red-500">❌ Minimal 1 karakter khusus</p>
            </div>
          </div>

          <!-- Confirm Pass -->
          <div class="mb-4 relative">
            <label for="confirm-password" class="block text-sm font-medium mb-1">Confirm Password</label>
            <div class="relative flex items-center">
              <input type="password" name="password_confirmation"  id="confirm-password" placeholder="Re-enter your password" required
                class="w-full px-4 py-2 border-b-2 border-[#081F5C] bg-transparent dark:border-[#FEFCFF] rounded-md focus:outline-none pr-12"
                oninput="checkPasswordMatch()" />
              <button type="button" id="toggleConfirmPassword" class="absolute right-3 flex items-center text-[#081F5C] dark:text-[#FEFCFF] focus:outline-none h-full">
                <i class="fa-solid fa-eye-slash" id="iconConfirmPassword"></i>
              </button>
            </div>
            <p id="passwordError" class="text-red-500 text-sm mt-1 hidden">Password tidak cocok.</p>
          </div>


          <div class="mb-6">
            <span class="block text-sm font-medium mb-2">Role</span>
            <label class="inline-flex items-center mr-4">
              <input type="radio" name="role" value="student" class="form-radio text-[#081F5C]" required />
              <span class="ml-2">Student</span>
            </label>
            <label class="inline-flex items-center mr-4">
              <input type="radio" name="role" value="mentor" class="form-radio text-[#081F5C]" required />
              <span class="ml-2">Mentor</span>
            </label>
            <label class="inline-flex items-center mr-4">
              <input type="radio" name="role" value="company" class="form-radio text-[#081F5C]" required />
              <span class="ml-2">Company</span>
            </label>
          </div>

          <button type="submit"
            class="w-full bg-[#081F5C] text-[#FEFCFF] dark:bg-blue-500 font-semibold py-2 px-4 rounded-md hover:bg-[#051133] transition duration-300">
            Sign Up
          </button>
        </form>
        <p class="text-sm mt-4 text-center">already have an account? <a href="{{ route('login') }}" class="text-blue-500 dark:text-blue-300 underline">Sign In</a></p>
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

      // Real-time password match checking
      function checkPasswordMatch() {
        const password = passwordInput.value;
        const confirm = confirmPasswordInput.value;
        const errorMsg = document.getElementById('passwordError');

        if (confirm === "") {
          errorMsg.classList.add("hidden");
        } else if (password !== confirm) {
          errorMsg.classList.remove("hidden");
        } else {
          errorMsg.classList.add("hidden");
        }
      }
      function validatePasswordRules() {
        const password = passwordInput.value;
      
        // Cek aturan
        const hasLength = password.length >= 8;
        const hasUpper = /[A-Z]/.test(password);
        const hasLower = /[a-z]/.test(password);
        const hasSpecial = /[`~!@#$%^&*()_+{[}:"|<>?,./;'\]-]/.test(password);
      
        // Update checklist warna & icon
        document.getElementById("ruleLength").textContent = (hasLength ? "✅" : "❌") + " Minimal 8 karakter";
        document.getElementById("ruleLength").className = hasLength ? "text-green-500" : "text-red-500";
      
        document.getElementById("ruleUpper").textContent = (hasUpper ? "✅" : "❌") + " Minimal 1 huruf besar (A-Z)";
        document.getElementById("ruleUpper").className = hasUpper ? "text-green-500" : "text-red-500";
      
        document.getElementById("ruleLower").textContent = (hasLower ? "✅" : "❌") + " Minimal 1 huruf kecil (a-z)";
        document.getElementById("ruleLower").className = hasLower ? "text-green-500" : "text-red-500";
      
        document.getElementById("ruleSpecial").textContent = (hasSpecial ? "✅" : "❌") + " Minimal 1 karakter khusus";
        document.getElementById("ruleSpecial").className = hasSpecial ? "text-green-500" : "text-red-500";
      }

      // Ubah validateForm supaya cek semua aturan
      function validateForm() {
        const password = passwordInput.value;
        const confirm = confirmPasswordInput.value;
      
        const isValid = password.length >= 8 &&
                        /[A-Z]/.test(password) &&
                        /[a-z]/.test(password) &&
                        /[`~!@#$%^&*.()_+{=}:"|<>?,/;'\-]/.test(password);
      
        if (!isValid) {
          alert("Password belum memenuhi semua persyaratan.");
          return false;
        }
      
        if (password !== confirm) {
          alert("Password dan konfirmasi password tidak cocok.");
          return false;
        }
        return true;
      }
    </script>
</body>
</html>
