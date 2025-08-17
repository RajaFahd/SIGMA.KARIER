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
    <title>SIGMA</title>
</head>
<body>
    @include('template.navbar')
    <section class="w-full h-screen bg-[#FEFCFF] text-[#081F5C] px-16 py-4 flex flex-col justify-center items-center">
        <div class="text-[#081F5C] flex justify-between items-center py-4 w-full max-w-7xl">
            <div class="max-w-2xl">
                <h1 class="text-5xl mb-8">
                    Sistem Layanan 
                    <span class="font-bold">Magang dan Mentoring</span> 
                    Andalan
                </h1>
                <h2 class="text-3xl mb-24">
                    Satu 
                    <span class="font-bold">Klik</span>
                    Langsung 
                    <span class="font-bold">Praktik</span> 
                </h2>
                <a href="signin" class="text-xl font-semibold text-[#FEFCFF] bg-[#081F5C] rounded-4xl px-8 py-4">Get Started for Free</a>
            </div>
            <div>
                <img src="{{ asset('homepage/foto_aji.png') }}" alt="" class="justify-end w-96">
            </div>
        </div>
    </section>
    <section class="w-full h-screen bg-[#FEFCFF] text-[#081F5C] px-16 py-4 flex flex-col justify-center items-center">
        <div class="text-[#081F5C] flex justify-between items-center py-4">
            <div class="">
                <img src="{{ asset('homepage/foto_bersama.png') }}" alt="" class="w-3/4">
            </div>
            <div>
                <h1 class="font-bold text-6xl mb-8">Why SIGMA?</h1>
                <p class="text-2xl">Bukan cuma cari tempat magang, kami bantu kamu jadi kandidat yang dicari perusahaan. Dengan mentoring, pelatihan, dan koneksi industri, SIGMA buka jalanmu menuju karier yang sesungguhnya.</p>
            </div>
        </div>
    </section>
    <section class="w-full min-h-screen bg-[#FEFCFF] text-[#FEFCFF] px-16 py-4 flex flex-col items-center gap-12">
      <!-- VISI -->
      <div class="relative max-w-4xl bg-[#081F5C] border-2 rounded-2xl p-6 pt-12">
        <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-[#051133] border-2 border-[#FEFCFF] px-6 py-2 rounded-xl font-bold text-[#FEFCFF] text-xl">
          Visi
        </div>
        <p class="text-[#FEFCFF] text-lg leading-relaxed text-justify">
          Menjadi platform unggulan dan mitra strategis dalam pengembangan karier, menciptakan ekosistem magang yang terintegrasi dan berkelanjutan di Indonesia.
        </p>
      </div>

      <!-- MISI -->
      <div class="relative max-w-4xl bg-[#081F5C] border-2 rounded-2xl p-6 pt-12">
        <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-[#051133] border-2 border-[#FEFCFF] px-6 py-2 rounded-xl font-bold text-[#FEFCFF] text-xl">
          Misi
        </div>
        <ol class="list-decimal list-inside text-[#FEFCFF] text-lg leading-relaxed space-y-2">
          <li>Memberdayakan mahasiswa dan <em>fresh graduate</em> Indonesia agar siap menghadapi dunia kerja yang dinamis</li>
          <li>Menyediakan informasi lowongan magang yang akurat dan cepat</li>
          <li>Memperluas kemitraan dengan universitas, lembaga pendidikan dan perusahaan</li>
          <li>Membekali mahasiswa dengan bimbingan komprehensif dan pelatihan relevan agar menjadi talenta unggul dan berdaya saing tinggi</li>
        </ol>
      </div>
    </section>
    <section class="w-full bg-[#FEFCFF] text-[#081F5C] px-16 py-8 flex justify-center items-center">
      <div class="flex flex-col lg:flex-row gap-8 items-center justify-between w-full max-w-7xl">

        <!-- Bagian Teks -->
        <div class="text-left lg:w-1/3 space-y-4">
          <h1 class="text-3xl lg:text-4xl font-medium">
            Belajar Langsung dari <span class="font-bold">Para Praktisi</span>.
          </h1>
          <h2 class="text-3xl lg:text-4xl italic">
            <span class="font-bold">Mentoring</span> Nyata, Bukan Sekadar <span class="font-bold italic">Teori</span>.
          </h2>
        </div>

        <!-- Bagian Card Mentor -->
        <div class="flex flex-wrap justify-center gap-6 lg:w-2/3">
          <!-- Card 1 -->
          <div class="bg-[#081F5C] text-[#FEFCFF] rounded-xl shadow-md p-4 w-48 flex flex-col items-center">
            <img src="nadiarahmawati.png" alt="Nadia" class="rounded-md mb-4 w-32 h-64 object-cover" />
          </div>

          <!-- Card 2 -->
          <div class="bg-[#081F5C] text-[#FEFCFF] rounded-xl shadow-md p-4 w-48 flex flex-col items-center">
            <img src="arifsetiawan.png" alt="Arif" class="rounded-md mb-4 w-32 h-64 object-cover" />
          </div>

          <!-- Card 3 -->
          <div class="bg-[#081F5C] text-[#FEFCFF] rounded-xl shadow-md p-4 w-48 flex flex-col items-center">
            <img src="dinaparamitha.png" alt="Dina" class="rounded-md mb-4 w-32 h-64 object-cover" />
          </div>
        </div>

      </div>
    </section>

    <section class="w-full bg-[#FEFCFF] text-[#081F5C] px-16 py-16 flex justify-center items-center">
      <div class="min-w-4/5 px-4">
        <!-- Judul -->
        <div class="text-center mb-10">
          <h1 class="text-3xl font-medium text-[#081F5C]">
            Apa Kata Mereka Tentang <span class="font-bold text-primary">SIGMA?</span>
          </h1>
        </div>
    
        <!-- Testimoni Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start justify-between">
            <img src="foto1.png" alt="Foto1" class="w-24 h-24 rounded-xl object-cover mb-4">
            <img src="foto1.png" alt="Foto2" class="w-24 h-24 rounded-xl object-cover mb-4">
            <img src="foto1.png" alt="Foto3" class="w-24 h-24 rounded-xl object-cover mb-4">
            <img src="foto1.png" alt="Foto4" class="w-24 h-24 rounded-xl object-cover mb-4">
            <img src="foto1.png" alt="Foto5" class="w-24 h-24 rounded-xl object-cover mb-4">
            <img src="foto1.png" alt="Foto6" class="w-24 h-24 rounded-xl object-cover mb-4">
        </div>
      </div>
    </section>
    <section class="py-16 bg-[#FEFCFF]">
      <div class="max-w-4xl mx-auto px-4">
        <h2 class="text-3xl font-extrabold text-center text-[#081F5C] mb-10">FAQ</h2>
        <div class="space-y-4">

          <!-- FAQ 1 -->
          <div class="border-b pb-4">
            <button onclick="toggleFaq(1)" class="flex justify-between items-center w-full text-left">
              <p class="text-sm font-bold text-[#081F5C]">Apa itu Sigma?</p>
              <span id="icon-1">▼</span>
            </button>
            <div id="answer-1" class="mt-2 text-sm text-[#081F5C] hidden">
              SIGMA adalah platform yang menghubungkan mahasiswa dan mentor profesional dalam program magang dan mentoring.
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="border-b pb-4">
            <button onclick="toggleFaq(2)" class="flex justify-between items-center w-full text-left">
              <p class="text-sm font-bold text-[#081F5C]">Apa saja layanan utama yang ditawarkan oleh SIGMA?</p>
              <span id="icon-2">▼</span>
            </button>
            <div id="answer-2" class="mt-2 text-sm text-[#081F5C] hidden">
              SIGMA menawarkan program mentoring, lowongan magang, koneksi profesional, dan pelatihan keterampilan.
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="border-b pb-4">
            <button onclick="toggleFaq(3)" class="flex justify-between items-center w-full text-left">
              <p class="text-sm font-bold text-[#081F5C]">Apakah mengikuti program SIGMA berbayar?</p>
              <span id="icon-3">▼</span>
            </button>
            <div id="answer-3" class="mt-2 text-sm text-[#081F5C] hidden">
              Sebagian layanan SIGMA gratis, namun beberapa program intensif atau eksklusif mungkin berbayar.
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="border-b pb-4">
            <button onclick="toggleFaq(4)" class="flex justify-between items-center w-full text-left">
              <p class="text-sm font-bold text-[#081F5C]">Bagaimana cara kerja platform SIGMA dalam membimbing peserta?</p>
              <span id="icon-4">▼</span>
            </button>
            <div id="answer-4" class="mt-2 text-sm text-[#081F5C] hidden">
              SIGMA mempertemukan peserta dengan mentor, menyediakan proyek nyata, feedback berkala, dan pelacakan perkembangan.
            </div>
          </div>

          <!-- FAQ 5 -->
          <div class="border-b pb-4">
            <button onclick="toggleFaq(5)" class="flex justify-between items-center w-full text-left">
              <p class="text-sm font-bold text-[#081F5C]">Jenis pelatihan atau skill apa saja yang akan diberikan?</p>
              <span id="icon-5">▼</span>
            </button>
            <div id="answer-5" class="mt-2 text-sm text-[#081F5C] hidden">
              Soft skill, hard skill, komunikasi profesional, manajemen proyek, dan keterampilan teknologi seperti web dev, UI/UX, dan lainnya.
            </div>
          </div>

        </div>
      </div>
    </section>

    <section class="py-16 bg-[#FEFCFF]">
      <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl md:text-3xl font-extrabold text-center text-[#081F5C] mb-8">
          MITRA PERUSAHAAN
        </h2>
        <div class="flex flex-wrap justify-center items-center gap-6">
          <img src="/logo1.png" alt="Logo 1" class="h-12">
          <img src="/logo2.png" alt="Logo 2" class="h-12">
          <img src="/logo3.png" alt="Logo 3" class="h-12">
          <img src="/logo4.png" alt="Logo 4" class="h-12">
          <img src="/logo5.png" alt="Logo 5" class="h-12">
          <img src="/logo6.png" alt="Logo 6" class="h-12">
          <img src="/logo7.png" alt="Logo 7" class="h-12">
          <img src="/logo8.png" alt="Logo 8" class="h-12">
        </div>
      </div>
    </section>
    @include('template.footer')
    <script>
      function toggleFaq(index) {
        const answer = document.getElementById('answer-' + index);
        const icon = document.getElementById('icon-' + index);
        const isHidden = answer.classList.contains('hidden');
        answer.classList.toggle('hidden');
        icon.textContent = isHidden ? '▲' : '▼';
      }
    </script>
</body>
</html>