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
    <aside class="w-64 bg-[#FEFCFF] h-screen shadow-md p-6 flex flex-col justify-between fixed top-0 left-0 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out overflow-y-auto"
           id="sidebar" 
           :class="{ '-translate-x-full': !open }">
        <!-- Bagian atas -->
        <div>
            @php
                $id = request()->route('id');
            @endphp
            <a href="{{ route('admin.home', $id) }}">
                <img class="h-10 lg:h-12 mb-8 lg:mb-12" src="{{ asset('logo/logo_side.png') }}" alt="SIGMA Logo">
            </a>
            <nav class="flex flex-col gap-3 text-sm font-bold text-[#081F5C]">
                <a href="{{ route('admin.home', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/home") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-house h-4 mt-1 text-sm"></i>Home</a>
                <a href="{{ route('admin.students.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-student") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-user-graduate h-4 mt-1 text-sm"></i>Manage Student</a>
                <a href="{{ route('admin.mentors.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-mentor") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-user h-4 mt-1 text-sm"></i>Manage Mentor</a>
                <a href="{{ route('admin.companies.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-company") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-building h-4 mt-1 text-sm"></i>Manage Company</a>
                <a href="{{ route('admin.jobs.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-job") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-file-invoice h-4 mt-1 text-sm"></i>Manage Job</a>
                <a href="{{ route('admin.classes.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-class") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-chalkboard-user h-4 mt-1 text-sm"></i>Manage Class</a>
                <a href="{{ route('admin.payment.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-payment") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-money-bill-wave h-4 mt-1 text-sm"></i>Manage Payment</a>
                <a href="{{ route('admin.honors.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-honor") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-money-bill-wave h-4 mt-1 text-sm"></i>Manage Honor</a>
                <a href="{{ route('admin.cart.show', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-cart") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-cart-shopping h-4 mt-1 text-sm"></i>Manage Cart</a>
                <a href="{{ route('admin.mentorships.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-mentorship") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-user h-4 mt-1 text-sm"></i>Manage Mentorship</a>
                <a href="{{ route('admin.admin.show', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-admin") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-user h-4 mt-1 text-sm"></i>Manage Admin</a>
            </nav>
        </div>
    </aside>
</div>