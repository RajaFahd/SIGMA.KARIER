<!-- NAVBAR -->
<nav class="w-full bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] px-6 md:px-16 py-4 border-b-2 border-[#081F5C] dark:border-[#FEFCFF] sticky top-0 z-50 opacity-95">
  <div class="mx-auto flex justify-between items-center">
    <!-- Logo -->
    <div>
      <a href="{{ route('index') }}">
        <img class="h-8 md:h-10 dark:brightness-0 dark:invert" src="{{ asset('logo/logo_side.png') }}" alt="SIGMA Logo">
      </a>
    </div>

    <!-- Menu untuk Desktop -->
    <div class="hidden md:flex items-center space-x-4 text-md">
      <a href="https://wa.me/6282373477243?text=Halo%20Admin%2C%20saya%20ingin%20bertanya%20tentang%20program%20SIGMA" target="_blank" rel="noopener noreferrer">
        Contact Admin
      </a>
      <a href="{{ route('login') }}" class="font-semibold border-2 border-[#081F5C] dark:border-[#FEFCFF]  rounded-lg px-2 py-1">Sign In</a>
      <a href="{{ route('signup') }}" class="font-semibold text-[#FEFCFF] border-2 border-[#081F5C] bg-[#081F5C] dark:border-blue-500 dark:bg-blue-500 dark rounded-lg px-2 py-1">Sign Up</a>
    </div>

    <!-- Burger Menu untuk Mobile -->
    <div class="md:hidden">
      <button id="menu-btn" class="text-2xl">&#9776;</button>
    </div>
  </div>

  <!-- Dropdown Mobile -->
  <div id="menu" class="hidden flex-col space-y-3 mt-4 text-sm md:hidden">
    <a href="https://wa.me/6282373477243?text=Halo%20Admin%2C%20saya%20ingin%20bertanya%20tentang%20program%20SIGMA" class="block">Contact Admin</a>
    <a href="{{ route('login') }}" class="block font-semibold border-2 border-[#081F5C] dark:border-[#FEFCFF] rounded-lg px-2 py-1 w-fit">Sign In</a>
    <a href="{{ route('signup') }}" class="block font-semibold text-[#FEFCFF] border-2 border-[#081F5C] bg-[#081F5C] dark:border-blue-500 dark:bg-blue-500 rounded-lg px-2 py-1 w-fit">Sign Up</a>
  </div>
</nav>

<script>
  document.getElementById("menu-btn").addEventListener("click", function () {
    document.getElementById("menu").classList.toggle("hidden");
  });
</script>