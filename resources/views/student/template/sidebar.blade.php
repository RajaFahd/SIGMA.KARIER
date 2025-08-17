<aside class="w-64 bg-[#FEFCFF] h-screen shadow-md p-6 flex flex-col justify-between fixed top-0 left-0 z-50">
    <!-- Bagian atas -->
    <div>
        @php
            $id = request()->route('id');
        @endphp
        <a href="{{ route('students.showHome', $id) }}">
            <img class="h-12 mb-12" src="{{ asset('logo/logo_side.png') }}" alt="SIGMA Logo">
        </a>

        <nav class="flex flex-col gap-2 text-xl font-bold text-[#081F5C]">
            <a href="{{ route('students.showHome', $id) }}"
               class="py-2 rounded-lg flex {{ request()->is("student/$id/home") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}">
                <i class="w-1/4 text-center fa-solid fa-house h-4 mt-1"></i>Home
            </a>

            <a href="{{ route('students.showMentorship', $id) }}"
               class="py-2 rounded-lg flex {{ request()->is("student/$id/mentorship") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}">
                <i class="w-1/4 text-center fa-solid fa-people-group h-4 mt-1"></i>Mentorship
            </a>

            <a href="{{ route('students.showConnection', $id) }}"
               class="py-2 rounded-lg flex {{ request()->is("student/$id/connection") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}">
                <i class="w-1/4 text-center fa-solid fa-people-arrows h-4 mt-1"></i>Connection
            </a>

            <a href="{{ route('students.showClass', $id) }}"
               class="py-2 rounded-lg flex {{ request()->is("student/$id/class") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}">
                <i class="w-1/4 text-center fa-solid fa-chalkboard-user h-4 mt-1"></i>Class
            </a>

            <a href="{{ route('students.showCart', $id) }}"
               class="py-2 rounded-lg flex {{ request()->is("student/$id/cart") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}">
                <i class="w-1/4 text-center fa-solid fa-cart-shopping h-4 mt-1"></i>Cart
            </a>

            <a href="{{ route('students.showPayment', $id) }}"
               class="py-2 rounded-lg flex {{ request()->is("student/$id/payment") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}">
                <i class="w-1/4 text-center fa-solid fa-money-bill-wave h-4 mt-1"></i>Payment
            </a>

            <a href="{{ route('students.showProfile', $id) }}"
               class="py-2 rounded-lg flex {{ request()->is("student/$id/profile") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}">
                <i class="w-1/4 text-center fa-solid fa-user h-4 mt-1"></i>Profile
            </a>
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
