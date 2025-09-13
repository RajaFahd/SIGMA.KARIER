<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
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
    <style>
      body {
        font-family: 'Poppins', sans-serif;
      }
    </style>
    <title>SIGMA-Admin</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
  <div class="flex">
    @include('admin.template.sidebar')

    <main class="flex-1 pb-6 ml-0 lg:ml-64">
      @include('admin.template.navbar')
      <div class="flex justify-between items-center mb-6 px-6">
        <div>
          <h1 class="text-2xl font-bold">Manage Payments</h1>
          <p class="text-sm text-gray-600 dark:text-gray-300">Overview & manage all student payments</p>
        </div>
      </div>

      <!-- Filters -->
      <form method="GET" class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow mb-6 grid grid-cols-1 md:grid-cols-4 gap-4 px-6 mx-6">
        <div>
          <label class="block text-xs font-semibold mb-1">Student Name</label>
          <input type="text" name="student" value="{{ request('student') }}" placeholder="Search by student" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Payment ID</label>
          <input type="text" name="payment_id" value="{{ request('payment_id') }}" placeholder="Search by payment ID" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm"/>
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1">Status</label>
          <select name="status" class="bg-transparent w-full border rounded-lg px-3 py-2 text-sm">
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="">All Status</option>
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
            <option class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF] dark:hover:bg-gray-950" value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
          </select>
        </div>
        <div class="flex items-end gap-2">
          <button type="submit" class="bg-[#00189D] dark:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
            <i class="fa-solid fa-filter"></i> Apply
          </button>
          <a href="{{ route('admin.payment.index', ['id' => $admin->id_admin]) }}" class="bg-gray-200 dark:bg-gray-600 px-4 py-2 rounded-lg text-sm">Reset</a>
        </div>
      </form>

      <!-- Payments List -->
      <div class="bg-white dark:bg-gray-700 rounded-xl shadow overflow-hidden mx-6">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-800">
              <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Payment ID</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Student</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Items</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Amount</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Method</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Payment Date</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-gray-500 dark:text-gray-300">
              @forelse($payments as $payment)
              <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm">#{{ $payment->id_payment }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="text-sm font-medium text-[#081F5C] dark:text-[#FEFCFF]">
                      {{ $payment->student->user->full_name }}
                    </div>
                  </div>
                  <div class="text-xs ">ID: {{ $payment->student->id_student }}</div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm max-w-xs">
                    @foreach($payment->student->cart as $item)
                      • {{ $item->item->title ?? $item->item->topic }}<br>
                    @endforeach
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                  Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm capitalize">
                  {{ $payment->methode }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @php
                        $nextStatus = match($payment->status) {
                            'pending' => 'paid',
                            'paid'    => 'failed',
                            'failed'  => 'pending',
                            default   => 'pending',
                        };
                    
                        $statusStyles = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'paid'    => 'bg-green-100 text-green-800',
                            'failed'  => 'bg-red-100 text-red-800',
                        ];
                    @endphp
                    
                    <form action="{{ route('admin.payment.updateStatus', ['id' => $admin->id_admin, 'id_payment' => $payment->id_payment]) }}" 
                          method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $nextStatus }}">
                        <button type="submit" 
                                class="px-2 py-1 rounded-full text-xs font-medium {{ $statusStyles[$payment->status] ?? '' }}">
                            {{ ucfirst($payment->status) }}
                        </button>
                    </form>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                  <form action="{{ route('admin.payment.updateDate', ['id' => $admin->id_admin, 'id_payment' => $payment->id_payment]) }}" 
                        method="POST" class="flex items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="datetime-local" name="payment_date" 
                           value="{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d\TH:i') : '' }}" 
                           class="bg-transparent border rounded px-2 py-1 text-xs">
                    <button type="submit" class="text-blue-500 hover:text-blue-600">
                      <i class="fas fa-save"></i>
                    </button>
                  </form>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <form action="{{ route('admin.payment.destroy', ['id' => $admin->id_admin, 'id_payment' => $payment->id_payment]) }}" 
                        method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-600" 
                            onclick="return confirm('Are you sure you want to delete this payment?')">
                      <i class="fas fa-trash"></i> Delete
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">
                  No payments found
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <!-- Pagination -->
      <div class="mt-6">
        {{ $payments->withQueryString()->links() }}
      </div>
      <div class="mt-8 lg:mt-10 bg-white dark:bg-gray-950 rounded-lg overflow-hidden mx-6">
          <h2 class="text-lg lg:text-xl font-bold p-4 border-b">Riwayat Transaksi</h2>
                                  
          <!-- Desktop Table -->
          <div class="rounded-lg">
              <table class="w-full table-auto">
                  <thead class="bg-gray-200 dark:bg-gray-800">
                      <tr>
                          <th class="w-[10%] p-3 text-center">ID</th>
                          <th class="w-[10%] p-3 text-center">ID Student</th>
                          <th class="w-[30%] p-3 text-left">Items</th>
                          <th class="w-[15%] p-3 text-left">Total Price</th>
                          <th class="w-[15%] p-3 text-left">Status</th>
                          <th class="w-[10%] p-3 text-left">Metode</th>
                          <th class="w-[10%] p-3 text-left">Aksi</th>
                      </tr>
                  </thead>
                  <tbody>
                      @forelse($histories as $history)
                          <tr class="border-b bg-gray-50 dark:bg-gray-700">
                              <td class="p-3 text-center">#{{ $history->id_history }}</td>
                              <td class="p-3 text-center">#{{ $history->id_student }}</td>
                              <td class="p-3">
                                  <div class="text-sm text-gray-500 dark:text-gray-300 max-w-xs">
                                      @foreach(explode(',', $history->name_item) as $item)
                                          • {{ trim($item) }}<br>
                                      @endforeach
                                  </div>
                              </td>
                              <td class="p-3">Rp {{ number_format($history->total_payment, 0, ',', '.') }}</td>
                              <td class="p-3">
                                  <div class="font-semibold py-2 px-4 rounded-full w-min text-sm
                                      {{ $history->status === 'pending' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                      {{ $history->status === 'paid' ? 'bg-green-200 text-green-800' : '' }}
                                      {{ $history->status === 'failed' ? 'bg-red-200 text-red-800' : '' }}
                                  ">
                                      {{ ucfirst($history->status) }}
                                  </div>
                              </td>
                              <td class="p-3">{{ $history->methode }}</td>
                              <td class="p-3">
                                  <form action="{{ route('admin.payment.history.destroy', ['id' => $admin->id_admin, 'id_history' => $history->id_history]) }}" method="POST" onsubmit="return confirm('Yakin mau hapus riwayat ini?')">
                                      @csrf
                                      @method('DELETE')
                                      <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
                                  </form>
                              </td>
                          </tr>
                      @empty
                          <tr>
                              <td colspan="5" class="p-3 text-center text-gray-500 dark:text-gray-300">Tidak ada riwayat transaksi.</td>
                          </tr>
                      @endforelse
                  </tbody>
              </table>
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