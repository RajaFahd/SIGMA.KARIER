<div x-data="{ open: window.innerWidth >= 1024 }" 
     @toggle-sidebar.window="open = !open"
     @resize.window="open = window.innerWidth >= 1024">

    <!-- Overlay -->
    <div 
        x-show="open && window.innerWidth < 1024" 
        @click="open = false"
        class="fixed inset-0 bg-transparent z-40 transition-opacity duration-300"
        x-transition.opacity>
    </div>
    <aside class="dark:bg-gray-950 dark:text-[#FEFCFF] w-64 bg-[#FEFCFF] h-screen shadow-lg dark:shadow-gray-500 p-6 flex flex-col justify-between fixed top-0 left-0 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out overflow-y-auto"
           id="sidebar" 
           :class="{ '-translate-x-full': !open }">
        <!-- Bagian atas -->
        <div>
            @php
                $id = request()->route('id');
            @endphp
            <a href="{{ route('companies.showHome', $id) }}">
                <img class="h-10 lg:h-12 mb-8 lg:mb-12 dark:brightness-0 dark:invert" src="{{ asset('logo/logo_side.png') }}" alt="SIGMA Logo">
            </a>
            <nav class="flex flex-col gap-6 text-base lg:text-xl font-bold text-[#081F5C] dark:text-[#FEFCFF]">
                <a href="{{ route('companies.showHome', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("company/{$id}/home") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-house h-4 text-sm lg:text-base"></i>Home</a>
                <a href="{{ route('companies.showConnection', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("company/{$id}/connection") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-people-arrows h-4 text-sm lg:text-base"></i>Connection</a>
                <a href="{{ route('companies.showVacancy', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("company/{$id}/vacancy") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-file-invoice h-4 text-sm lg:text-base"></i>Vacancy</a>
                <a href="{{ route('companies.showApplication', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("company/{$id}/application") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-arrows-down-to-people h-4 text-sm lg:text-base"></i>Application</a>
                <a href="{{ route('companies.showProfile', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("company/{$id}/profile") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-user h-4 text-sm lg:text-base"></i>Profile</a>
            </nav>
        </div>

        <!-- Bagian bawah -->
        <div class="bg-[#081F5C] dark:bg-gray-800 rounded-2xl w-40 lg:w-48 h-40 lg:h-48 p-4 lg:p-6 text-center relative mx-auto">
            <div class="absolute -top-8 lg:-top-10 left-1/2 transform -translate-x-1/2 bg-[#FFF3B0] w-16 lg:w-20 h-16 lg:h-20 rounded-full flex items-center justify-center">
                <i class="fa-solid fa-circle-question text-[#081F5C] dark:text-gray-950 text-4xl lg:text-5xl"></i>
            </div>
    
            <p class="mt-8 lg:mt-10 text-sm lg:text-lg font-bold text-[#FEFCFF]">HELP CENTER</p>
            <p class="text-xs text-[#FEFCFF] mt-1">Have a problem?</p>
            <p class="text-xs text-[#FEFCFF]">Send us a message!</p>
    
            <button class="bg-[#FFF3B0] text-[#081F5C] mt-2 lg:mt-4 py-1 lg:py-2 px-3 lg:px-4 rounded-full text-xs font-semibold hover:bg-[#f0e29b] transition">
                <a href="https://wa.me/6282373477243?text=Halo%20Admin%2C%20saya%20ingin%20bertanya%20tentang%20program%20SIGMA" target="_blank" rel="noopener noreferrer">
                  Go to help center
                </a>
            </button>
        </div>
    </aside>
</div>
