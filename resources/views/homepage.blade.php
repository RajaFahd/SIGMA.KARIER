<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="icon" href="{{ asset('logo/logo_s.png') }}" type="image/png">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class', // aktifkan dark mode berbasis class
    }
  </script>
  <style>
    body { font-family: 'Poppins', sans-serif; }
  </style>
  <title>SIGMA</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">

  @include('template.navbar')

  <!-- HERO -->
  <section class="w-full px-4 sm:px-8 lg:px-16 flex flex-col lg:flex-row justify-center items-center gap-8 py-8">
    <div data-aos="fade-up" data-aos-duration="2000" class="max-w-2xl text-center lg:text-left mt-40 lg:mt-0 ">
      <h1 class="text-3xl sm:text-4xl lg:text-5xl mb-6">
        Sistem Layanan <span class="font-bold">Magang dan Mentoring</span> Andalan
      </h1>
      <h2 class="text-xl sm:text-2xl lg:text-3xl mb-12">
        Satu <span class="font-bold">Klik</span> Langsung <span class="font-bold">Praktik</span>
      </h2>
      <a href="signin" class="inline-block text-base sm:text-lg lg:text-xl font-semibold text-[#FEFCFF] bg-[#081F5C] dark:bg-blue-500 rounded-full px-6 sm:px-8 py-3 sm:py-4">
        Get Started for Free
      </a>
    </div>
    <div data-aos="fade-up" data-aos-duration="2000" class="w-full max-w-xs sm:max-w-sm lg:max-w-md">
      <img src="{{ asset('homepage/foto_aji.png') }}" alt="Hero Image" class="w-full">
    </div>
  </section>

  <!-- WHY SIGMA -->
  <section class="w-full px-4 sm:px-8 lg:px-16 py-8 flex flex-col-reverse lg:flex-row justify-center items-center gap-8">
    <div data-aos="fade-up" data-aos-duration="2000" class="w-full lg:w-1/4">
      <img src="{{ asset('homepage/foto_bersama.png') }}" alt="" class="w-full">
    </div>
    <div data-aos="fade-up" data-aos-duration="2000" class="w-full lg:w-1/2 text-center lg:text-left">
      <h1 class="font-bold text-3xl sm:text-4xl lg:text-6xl mb-6">Why SIGMA?</h1>
      <p class="text-base sm:text-lg lg:text-2xl leading-relaxed">
        Bukan cuma cari tempat magang, kami bantu kamu jadi kandidat yang dicari perusahaan. Dengan mentoring, pelatihan, dan koneksi industri, SIGMA buka jalanmu menuju karier yang sesungguhnya.
      </p>
    </div>
  </section>

  <!-- VISI & MISI -->
  <section class="w-full min-h-screen px-4 sm:px-8 lg:px-16 py-8 flex flex-col items-center gap-12">
    <div data-aos="fade-up" data-aos-duration="2000" class="relative max-w-4xl bg-[#081F5C] dark:bg-gray-700 border-2 rounded-2xl p-6 pt-12">
      <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-[#051133] dark:bg-gray-800 border-2 border-[#FEFCFF] px-6 py-2 rounded-xl font-bold text-[#FEFCFF] text-lg sm:text-xl">
        Visi
      </div>
      <p class="text-[#FEFCFF] text-base sm:text-lg leading-relaxed text-justify">
        Menjadi platform unggulan dan mitra strategis dalam pengembangan karier, menciptakan ekosistem magang yang terintegrasi dan berkelanjutan di Indonesia.
      </p>
    </div>
    <div data-aos="fade-up" data-aos-duration="2000" class="relative max-w-4xl bg-[#081F5C] dark:bg-gray-700 border-2 rounded-2xl p-6 pt-12">
      <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-[#051133] dark:bg-gray-800 border-2 border-[#FEFCFF] px-6 py-2 rounded-xl font-bold text-[#FEFCFF] text-lg sm:text-xl">
        Misi
      </div>
      <ol class="list-decimal list-inside text-[#FEFCFF] text-base sm:text-lg leading-relaxed space-y-2">
        <li>Memberdayakan mahasiswa dan <em>fresh graduate</em> Indonesia agar siap menghadapi dunia kerja yang dinamis</li>
        <li>Menyediakan informasi lowongan magang yang akurat dan cepat</li>
        <li>Memperluas kemitraan dengan universitas, lembaga pendidikan dan perusahaan</li>
        <li>Membekali mahasiswa dengan bimbingan komprehensif dan pelatihan relevan agar menjadi talenta unggul dan berdaya saing tinggi</li>
      </ol>
    </div>
  </section>

  <!-- MENTORING -->
  <section class="w-full px-4 sm:px-8 lg:px-16 py-12 flex flex-col lg:flex-row gap-8 items-center max-w-7xl mx-auto">
    <div class="text-center lg:text-left lg:w-1/3 space-y-4">
      <h1 data-aos="fade-right" data-aos-duration="2000" class="text-2xl sm:text-3xl lg:text-4xl font-medium">
        Belajar Langsung dari <span class="font-bold">Para Praktisi</span>.
      </h1>
      <h2 data-aos="fade-left" data-aos-duration="2000" class="text-2xl sm:text-3xl lg:text-4xl italic">
        <span class="font-bold">Mentoring</span> Nyata, Bukan Sekadar <span class="font-bold italic">Teori</span>.
      </h2>
    </div>
    <div class="flex flex-wrap justify-center gap-6 lg:w-2/3">
      @forelse($banners as $banner)
        <div data-aos="fade-up" data-aos-duration="2000" class="rounded-xl shadow-md flex flex-col items-center">
          <img src="{{ asset('storage/'.$banner->img) }}" alt="Banner" class="rounded-md w-48 h-72 object-cover" />
        </div>
      @empty
        <div data-aos="fade-up" data-aos-duration="2000" class="rounded-md w-48 h-72 bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
          Empty
        </div>
      @endforelse
    </div>
  </section>

  <!-- TESTIMONI -->
  <section data-aos="fade-up" data-aos-duration="2000" class="w-full sm:px-8 lg:px-16 py-12 px-4">
    <div class="text-center mb-8">
      <h1 class="text-2xl sm:text-3xl font-medium">
        Apa Kata Mereka Tentang <span class="font-bold">SIGMA?</span>
      </h1>
    </div>
    <div class="flex flex-wrap gap-4 justify-center items-center">
      @forelse($ratings as $rating)
        <img src="{{ asset('storage/'.$rating->img) }}" alt="Rating" class="w-full md:w-3/4 lg:w-1/2 rounded-xl object-cover">
      @empty
        <div class="w-96 h-52 bg-gray-200 flex items-center justify-center text-gray-600 font-bold rounded-xl">
          Empty
        </div>
      @endforelse
    </div>
  </section>

  <!-- FAQ -->
  <section class="py-12 px-4 sm:px-8 lg:px-16">
    <div data-aos="fade-up" data-aos-duration="2000" class="max-w-4xl mx-auto">
      <h2 class="text-2xl sm:text-3xl font-extrabold text-center mb-8">FAQ</h2>
      <div class="space-y-4">
        <!-- FAQ Item -->
        <div class="border-b pb-4">
          <button onclick="toggleFaq(1)" class="flex justify-between items-center w-full text-left">
            <p class="text-sm sm:text-base font-bold">Apa itu SIGMA?</p>
            <span id="icon-1">▼</span>
          </button>
          <div id="answer-1" class="mt-2 text-sm sm:text-base hidden">
            SIGMA (Sistem Layanan Magang dan Mentoring Andalan) merupakan platform digital yang  didukung oleh Kementrian Pendidikan Sains dan Teknologi melalui Program Kreativitas Mahasiswa (PKM) Tahun 2025. Dengan Tujuan membantu mahasiswa dan fresh graduate lebih mudah mencari peluang magang dan mempersiapkan diri untuk dunia kerja. Kami tidak hanya menyediakan lowongan magang, tetapi juga terdapat bimbingan karier dan pelatihan lengkap.
          </div>
        </div>
        <div class="border-b pb-4">
          <button onclick="toggleFaq(2)" class="flex justify-between items-center w-full text-left">
            <p class="text-sm sm:text-base font-bold">Apakah layanan SIGMA berbayar?</p>
            <span id="icon-2">▼</span>
          </button>
          <div id="answer-2" class="mt-2 text-sm sm:text-base hidden">
            Informasi lowongan magang dapat diakses secara gratis. Namun, untuk beberapa sesi class dan mentoring dengan mentor profesional, kami menyediakan pilihan layanan berbayar yang dirancang untuk memberikan nilai tambah maksimal bagi pengguna namun dengan harga pas di kantong mahasiswa.
          </div>
        </div>
        <div class="border-b pb-4">
          <button onclick="toggleFaq(3)" class="flex justify-between items-center w-full text-left">
            <p class="text-sm sm:text-base font-bold"> Apa bedanya SIGMA dengan Platform lainnya?</p>
            <span id="icon-3">▼</span>
          </button>
          <div id="answer-3" class="mt-2 text-sm sm:text-base hidden">
            Fokus utama kami adalah pada pengembangan karier mahasiswa. Kami menyediakan layanan informasi magang dan menyediakan mentoring dengan profesional dan berbagai pelatihan khusus yang disesuaikan dengan kebutuhan mahasiswa. Ini membuat kami berbeda dari platform umum yang lebih berfokus pada lowongan kerja.
          </div>
        </div>
        <div class="border-b pb-4">
          <button onclick="toggleFaq(4)" class="flex justify-between items-center w-full text-left">
            <p class="text-sm sm:text-base font-bold">Apakah SIGMA terbuka untuk Mahasiswa di seluruh Indonesia?</p>
            <span id="icon-4">▼</span>
          </button>
          <div id="answer-4" class="mt-2 text-sm sm:text-base hidden">
            SIGMA terbuka untuk mahasiswa dari berbagai jurusan dan fresh graduate yang ingin memulai karier atau mencari pengalaman magang di seluruh Indonesia
          </div>
        </div>
        <div class="border-b pb-4">
          <button onclick="toggleFaq(5)" class="flex justify-between items-center w-full text-left">
            <p class="text-sm sm:text-base font-bold">Apakah semua mentor di SIGMA terverifikasi?</p>
            <span id="icon-5">▼</span>
          </button>
          <div id="answer-5" class="mt-2 text-sm sm:text-base hidden">
            Ya, semua mentor di SIGMA adalah profesional yang telah memiliki pengalaman kerja yang kuat dan memiliki pengalaman luas di bidangnya masing-masing dan berkomitmen untuk membimbing para mahasiswa.
          </div>
        </div>
        <!-- Tambahin FAQ lainnya sama kaya sebelumnya -->
      </div>
    </div>
  </section>

  <!-- MITRA -->
  <section class="pt-12 px-4 sm:px-8 lg:px-16">
    <div class="max-w-6xl mx-auto">
      <h2 data-aos="fade-right" data-aos-duration="2000" class="text-xl sm:text-2xl md:text-3xl font-extrabold text-center mb-8">
        MITRA PERUSAHAAN
      </h2>
      <div data-aos="fade-left" data-aos-duration="2000" class="flex flex-wrap justify-center items-center gap-4 dark:bg-[#FEFCFF] rounded-t-xl p-4">
        @forelse($mitras as $mitra)
          <img src="{{ asset('storage/'.$mitra->img) }}" alt="Mitra Logo" class="h-10 sm:h-12 md:h-14">
        @empty
          <div class="h-10 sm:h-12 md:h-14 w-40 bg-gray-200 flex items-center justify-center text-gray-600 font-bold rounded-md">
            Empty
          </div>
        @endforelse
      </div>
    </div>
  </section>

  @include('template.footer')

  <script>
    const html = document.documentElement;
        
    // Cek preferensi user di localStorage
    if (localStorage.getItem("theme") === "dark") {
      html.classList.add("dark");
    } else {
      html.classList.remove("dark");
    }
    function toggleFaq(index) {
      const answer = document.getElementById('answer-' + index);
      const icon = document.getElementById('icon-' + index);
      const isHidden = answer.classList.contains('hidden');
      answer.classList.toggle('hidden');
      icon.textContent = isHidden ? '▲' : '▼';
    }
  </script>
  <script>
    AOS.init();
  </script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</body>
</html>
