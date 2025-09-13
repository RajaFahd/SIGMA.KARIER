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
            <a href="{{ route('admin.home', $id) }}">
                <img class="h-10 lg:h-12 mb-8 lg:mb-12 dark:brightness-0 dark:invert" src="{{ asset('logo/logo_side.png') }}" alt="SIGMA Logo">
            </a>
            <nav class="flex flex-col gap-3 text-sm font-bold text-[#081F5C] dark:text-[#FEFCFF]">
                <a href="{{ route('admin.home', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/home") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-house h-4 text-sm"></i>Home</a>
                <a href="{{ route('admin.students.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-student") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-user-graduate h-4 text-sm"></i>Manage Student</a>
                <a href="{{ route('admin.mentors.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-mentor") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-user h-4 text-sm"></i>Manage Mentor</a>
                <a href="{{ route('admin.companies.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-company") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-building h-4 text-sm"></i>Manage Company</a>
                <a href="{{ route('admin.jobs.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-job") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-file-invoice h-4 text-sm"></i>Manage Job</a>
                <a href="{{ route('admin.classes.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-class") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-chalkboard-user h-4 text-sm"></i>Manage Class</a>
                <a href="{{ route('admin.mentorships.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-mentorship") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-user h-4 text-sm"></i>Manage Mentorship</a>
                <a href="{{ route('admin.payment.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-payment") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-money-bill-wave h-4 text-sm"></i>Manage Payment</a>
                <a href="{{ route('admin.cart.show', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-cart") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-cart-shopping h-4 text-sm"></i>Manage Cart</a>
                <a href="{{ route('admin.honors.index', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-honor") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-money-bill-wave h-4 text-sm"></i>Manage Honor</a>
                <a href="{{ route('admin.admin.show', $id) }}" class="py-1 lg:py-2 rounded-lg flex {{ request()->is("admin/{$id}/manage-admin") ? 'bg-[#081F5C] text-[#FEFCFF] dark:bg-gray-800 dark:text-[#FEFCFF]' : 'hover:bg-[#081F5C] hover:text-[#FEFCFF] dark:hover:bg-gray-800 dark:hover:text-[#FEFCFF]' }}"><i class="w-1/4 text-center fa-solid fa-user h-4 text-sm"></i>Manage Admin</a>
                <div class="px-4 py-2">
                    <label class="relative inline-flex items-center cursor-pointer group" for="dark-toggle">                    
                        <input type="checkbox" id="dark-toggle" class="sr-only peer" />                  
                        <div  
                        class="w-12 h-6 bg-gradient-to-r from-gray-300 to-gray-400 dark:from-gray-700
                        dark:to-gray-600 rounded-full peer shadow-lg transition-all duration-500
                        peer-checked:after:translate-x-6 after:content-['☀️'] after:absolute after:top-1 after:left-1 after:rounded-full after:h-4 after:w-4
                        after:transition-all after:duration-500 after:flex after:items-center after:justify-center after:text-lg after:shadow-xl peer-checked:bg-gradient-to-r                    
                        peer-checked:from-indigo-600 peer-checked:to-purple-600                    
                        peer-checked:after:content-['🌙'] hover:scale-105"               
                        >
                        </div>
                    </label>
                </div>   
            </nav>
        </div>
    </aside>
</div>