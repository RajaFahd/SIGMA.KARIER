@php
    $userId = auth()->user()->id;
    $fullName = $student->full_name ?? 'User ' . ($student->id_user ?? $userId);
    $id = $student->id_student;
    $imgPath = $student && $student->img 
        ? asset('storage/' . $student->img)
        : asset('assets/icon/person.svg');
@endphp

<div class="w-full sticky top-0 z-40 flex justify-between items-center px-6 py-4 bg-[#FEFCFF]" x-data="{ open: false, sidebarOpen: false }">
    <!-- Toggle Button untuk Mobile -->
    <button @click="$dispatch('toggle-sidebar')" class="lg:hidden focus:outline-none">
        <i class="fas fa-bars text-2xl text-[#081F5C]"></i>
    </button>
    <a href="{{ route('students.showHome', $id) }}" class="lg:hidden focus:outline-none">
        <img class="h-10" src="{{ asset('logo/logo_s.png') }}" alt="SIGMA Logo">
    </a>
    <!-- Teks Sapaan (hidden di mobile/tablet, muncul di desktop) -->
    <div class="hidden lg:block">
        <h2 class="text-lg font-semibold text-[#081F5C]">
            Hallo, {{ $fullName }}!
        </h2>
        <h3 class="text-md text-[#081F5C]">Let's learn something new today!</h3>
    </div>

    <div class="flex items-center gap-4 relative">
        <button @click="open = !open" class="focus:outline-none">
            @if($student->first() && $student->first()->img)
                <img src="{{ $imgPath }}" alt="Foto {{ $fullName }}" class="w-8 h-8 lg:w-12 lg:h-12 rounded-full object-cover">
            @else
                <div class="w-8 h-8 lg:w-12 lg:h-12 rounded-full bg-gray-200 flex items-center justify-center">
                    <i class="fas fa-user text-gray-500"></i>
                </div>
            @endif
        </button>

        <!-- Dropdown menu -->
        <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg z-10">
            <ul class="py-2 text-sm text-gray-700">
                <li>
                    <a href="{{ route('students.showProfile', ['id' => $student->id_student]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                        <i class="fa fa-user mr-2"></i> Profile
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('signout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center px-4 py-2 hover:bg-gray-100">
                            <i class="fa fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
