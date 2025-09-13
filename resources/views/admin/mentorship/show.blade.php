<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>SIGMA-Admin</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo/logo_s.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class', // aktifkan dark mode berbasis class
      }
    </script>
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    <div class="flex">
        @include('admin.template.sidebar')

        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6 p-6 border-b">
                <h1 class="text-2xl font-bold">Mentorship Detail</h1>
                <a href="{{ route('admin.mentorships.index', $admin->id_admin) }}"
                   class="px-4 py-2 bg-[#081F5C] dark:bg-gray-800 text-white rounded-lg shadow hover:bg-[#0A2A80] flex items-center gap-2">
                    <i class="fa fa-arrow-left"></i>
                    <span>Back</span>
                </a>
            </div>

            <!-- Content Card -->
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6 mx-6 space-y-6">
                <h2 class="text-lg font-semibold">Mentorship Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Mentor -->
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-300">Mentor</p>
                        <p class="font-medium">{{ $mentorship->mentor->first()->full_name ?? '-' }}</p>
                    </div>

                    <!-- Student + Payment Form -->
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-300 mb-2">Student & Payment</p>
                        <form action="{{ route('admin.mentorships.student.store', ['id' =>$admin->id_admin, 'id_mentorship'=>$mentorship->id_mentorship]) }}" 
                              method="POST" class="space-y-4">
                            @csrf

                            <div>
                                <label for="id_history" class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Transaction History</label>
                                <select name="id_history" class="bg-transparent form-select w-full rounded-lg border px-2 py-1 text-sm">
                                    <option value="">-- Pilih Transaksi --</option>
                                    @foreach($histories as $history)
                                        @if($history->status == 'paid') {{-- Hanya tampilkan yang status paid --}}
                                            @php
                                                $isSelected = isset($mentorship) && $mentorship->student->contains('id_student', $history->id_student);
                                            @endphp
                                            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="{{ $history->id_history }}" @if($isSelected) selected @endif>
                                                🧾 History #{{ $history->id_history }} |
                                                👤 {{ $history->student->full_name ?? ($history->student_name ?? '-') }} |
                                                💰 Rp{{ number_format($history->total_payment,0,',','.') }} |
                                                📅 {{ $history->created_at->format('d M Y') }} |
                                                ✅ {{ strtoupper($history->status) }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>   
                            <button type="submit"
                                    class="w-full bg-[#081F5C] hover:bg-[#0A2A80] dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-medium px-4 py-2 rounded-lg shadow">
                                @if($mentorship->student->isNotEmpty())
                                    Update
                                @else
                                    Add
                                @endif
                            </button>
                        </form>

                        @if($mentorship->student->isNotEmpty())
                            <p class="mt-3 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Current Student: {{ $mentorship->student->first()->full_name }}
                            </p>
                        @endif
                    </div>

                    <!-- Start Date -->
                    <div>
                        <p class="text-sm text-gray-500">Start Date</p>
                        <p class="font-medium">{{ $mentorship->start_time }}</p>
                    </div>

                    <!-- End Date -->
                    <div>
                        <p class="text-sm text-gray-500">End Date</p>
                        <p class="font-medium">{{ $mentorship->end_time }}</p>
                    </div>

                    <!-- Topic -->
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Topic</p>
                        <p class="font-medium">{{ $mentorship->topic }}</p>
                    </div>

                    <!-- Status -->
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Status</p>
                        <form action="{{ route('admin.mentorships.toggleStatus', ['id' => $admin->id_admin, 'id_mentorship' => $mentorship->id_mentorship]) }}" method="POST">
                          @csrf
                          @method('PATCH')
                          <button type="submit" class="text-xs px-3 py-1 rounded-full font-semibold 
                            {{ $mentorship->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $mentorship->status === 'ongoing' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $mentorship->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $mentorship->status === 'canceled' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ ucfirst($mentorship->status) }}
                          </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
      const darkToggle = document.querySelector("#dark-toggle");
      const html = document.documentElement;
      // Cek preferensi user di localStorage
      if (localStorage.getItem("theme") === "dark") {
        html.classList.add("dark");
        darkToggle.checked = true; // sinkron toggle
      }
    
      // Event toggle
      darkToggle.addEventListener("change", function () {
        if (this.checked) {
          html.classList.add("dark");
          localStorage.setItem("theme", "dark");
        } else {
          html.classList.remove("dark");
          localStorage.setItem("theme", "light");
        }
      });
    </script>    
</body>
</html>
