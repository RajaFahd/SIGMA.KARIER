<!-- FOOTER -->
<footer class="w-full bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] px-6 md:px-16 pt-4 pb-2 lg:py-4 border-t-2 border-[#081F5C] dark:border-[#FEFCFF]">
  <div class="mx-auto flex flex-row justify-between items-center text-left space-y-3 md:space-y-0">
    <!-- Kiri -->
    <div class="container flex flex-col items-start">
      <img class="h-6 md:h-10 dark:brightness-0 dark:invert" src="{{ asset('logo/logo_side.png') }}" alt="SIGMA Logo">
      <h2 class="text-xs md:text-md">
        Satu 
        <span class="font-bold">Klik</span>
        Langsung 
        <span class="font-bold">Praktik</span> 
      </h2>
    </div>
    <div class="container mx-auto text-center hidden sm:block">
      <p class="text-xs md:text-sm">
        Copyright &copy; <span id="year"></span> SIGMA Karier All rights reserved.
      </p>
    </div>
    <!-- Kanan -->
    <div class="container flex space-x-4 mb-auto lg:my-auto justify-end">
      <a href="https://www.instagram.com/sigma.karier?igsh=Nm5vOGl1dG1pdWlw">
        <i class="fab fa-instagram text-[#FEFCFF] bg-[#081F5C] dark:bg-gray-500 dark:text-[#FEFCFF] rounded-full text-md md:text-2xl p-2"></i>
      </a>
      <a href="https://www.tiktok.com/@sigma.karier?_t=ZS-8z1OJSojay1&_r=1">
        <i class="fab fa-tiktok text-[#FEFCFF] bg-[#081F5C] dark:bg-gray-500 dark:text-[#FEFCFF] rounded-full text-md md:text-2xl p-2"></i>
      </a>
    </div>
  </div>
</footer>
<script>
  document.getElementById("year").textContent = new Date().getFullYear();
</script>