<aside class="w-64 bg-[#FEFCFF] h-screen shadow-md p-6 flex flex-col justify-between fixed top-0 left-0 z-50">
    <!-- Bagian atas -->
    <div>
        @php
            $id = request()->route('id');
        @endphp
        <a href="{{ route('admin.home', $id) }}">
            <img class="h-12 mb-12" src="{{ asset('logo/logo_side.png') }}" alt="SIGMA Logo">
        </a>
        <nav class="flex flex-col gap-3 text-sm font-bold text-[#081F5C]">
            <a href="{{ route('admin.home', $id) }}" class="py-2 rounded-lg flex {{ request()->is("admin/{$id}/home") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-house h-4 mt-1"></i>Home</a>
            <a href="{{ route('admin.students.index', $id) }}" class="py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-student") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-user-graduate h-4 mt-1"></i>Manage Student</a>
            <a href="{{ route('admin.mentors.index', $id) }}" class="py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-mentor") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-user h-4 mt-1"></i>Manage Mentor</a>
            <a href="{{ route('admin.companies.index', $id) }}" class="py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-company") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-building h-4 mt-1"></i>Manage Company</a>
            <a href="{{ route('admin.jobs.index', $id) }}" class="py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-job") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-file-invoice h-4 mt-1"></i>Manage Job</a>
            <a href="{{ route('admin.classes.index', $id) }}" class="py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-class") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-chalkboard-user h-4 mt-1"></i>Manage Class</a>
            <a href="{{ route('admin.payment.index', $id) }}" class="py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-payment") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-money-bill-wave h-4 mt-1"></i>Manage Payment</a>
            <a href="{{ route('admin.honors.index', $id) }}" class="py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-honor") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-money-bill-wave h-4 mt-1"></i>Manage Honor</a>
            <a href="{{ route('admin.cart.show', $id) }}" class="py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-cart") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-cart-shopping h-4 mt-1"></i>Manage Cart</a>
            <a href="{{ route('admin.mentorships.index', $id) }}" class="py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-mentorship") ? 'bg-[#FFF3B0]' : 'hover:bg-[#FFF3B0]' }}"><i class="w-1/4 text-center fa-solid fa-user h-4 mt-1"></i>Manage Mentorship</a>
        </nav>
    </div>
</aside>
