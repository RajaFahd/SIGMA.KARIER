@php
    $userId = auth()->user()->id;
    $id = $admin->id_admin;
@endphp

<div class="w-full sticky top-0 z-40 flex justify-between lg:justify-end items-center px-6 py-4 bg-[#FEFCFF] dark:bg-gray-950 dark:text-[#FEFCFF]" x-data="{ open: false, sidebarOpen: false }">
    <!-- Toggle Button untuk Mobile -->
    <button @click="$dispatch('toggle-sidebar')" class="lg:hidden focus:outline-none">
        <i class="fas fa-bars text-2xl text-[#081F5C] dark:text-[#FEFCFF]"></i>
    </button>
    <a href="{{ route('admin.home', $id) }}" class="lg:hidden focus:outline-none">
        <img class="h-10 dark:brightness-0 dark:invert" src="{{ asset('logo/logo_s.png') }}" alt="SIGMA Logo">
    </a>
    <form method="POST" action="{{ route('signout') }}">
        @csrf
        <button type="submit" class="flex items-center px-4 py-2 hover:bg-gray-100">
            <i class="fa fa-sign-out-alt text-2xl"></i>
        </button>
    </form>
</div>