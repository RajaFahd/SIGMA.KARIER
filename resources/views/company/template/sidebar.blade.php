<aside class="w-64 bg-[#FEFCFF] h-screen shadow-md p-6 flex flex-col justify-between fixed top-0 left-0 z-50">
    <!-- Bagian atas -->
    <div>
        @php
            $id = request()->route('id');
        @endphp
        <a href="{{ route('companies.showHome', $id) }}">
            <img class="h-12 mb-12" src="{{ asset('logo/logo_side.png') }}" alt="SIGMA Logo">
        </a>
        <nav class="flex flex-col gap-6 text-xl font-bold text-[#081F5C]">
            <a href="{{ route('companies.showHome', $id) }}" class="py-2 rounded-lg flex {{ request()->is("company/{$id}/home") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-house h-4 mt-1"></i>Home</a>
            <a href="{{ route('companies.showConnection', $id) }}" class="py-2 rounded-lg flex {{ request()->is("company/{$id}/connection") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-people-arrows h-4 mt-1"></i>Connection</a>
            <a href="{{ route('companies.showVacancy', $id) }}" class="py-2 rounded-lg flex {{ request()->is("company/{$id}/vacancy") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-file-invoice h-4 mt-1"></i>Vacancy</a>
            <a href="{{ route('companies.showApplication', $id) }}" class="py-2 rounded-lg flex {{ request()->is("company/{$id}/application") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-arrows-down-to-people h-4 mt-1"></i>Application</a>
            <a href="{{ route('companies.showProfile', $id) }}" class="py-2 rounded-lg flex {{ request()->is("company/{$id}/profile") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-user h-4 mt-1"></i>Profile</a>
        </nav>
    </div>

    <!-- Bagian bawah -->
    <div class="bg-[#081F5C] rounded-4xl w-48 h-48 p-6 text-center relative mx-auto">
        <div class="absolute -top-10 left-1/2 transform -translate-x-1/2 bg-[#FFF3B0] w-20 h-20 rounded-full flex items-center justify-center">
            <i class="fa-solid fa-circle-question text-[#081F5C] text-5xl"></i>
        </div>

        <p class="mt-10 text-lg font-bold text-[#FEFCFF]">HELP CENTER</p>
        <p class="text-xs text-[#FEFCFF] mt-1">Have a problem?</p>
        <p class="text-xs text-[#FEFCFF]">Send us a message!</p>

        <button class="bg-[#FFF3B0] text-[#081F5C] mt-4 py-2 px-4 rounded-full text-xs font-semibold hover:bg-[#f0e29b] transition">
            Go to help center
        </button>
    </div>
</aside>
