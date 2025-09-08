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
    <title>SIGMA-Student</title>
</head>
<body class="bg-[#FEFCFF] text-[#081F5C] dark:bg-gray-950 dark:text-[#FEFCFF]">
    <div class="flex">
        @include('student.template.sidebar')
        <main class="flex-1 pb-6 ml-0 lg:ml-64">
            @include('student.template.navbar')
            <div class="container mx-auto px-4 lg:px-6 py-6 lg:py-8">
                <h1 class="text-xl lg:text-2xl font-bold mb-4 lg:mb-6">Pembayaran</h1>

                <!-- Table untuk Desktop -->
                <div class="hidden lg:block bg-white dark:bg-gray-700 shadow rounded-lg overflow-hidden">
                    <table class="w-full table-auto">
                        <thead class="bg-gray-200 dark:bg-gray-800">
                            <tr>
                                <th class="w-[30%] p-3 text-left">Items</th>
                                <th class="w-[15%] p-3 text-left">Total Price</th>
                                <th class="w-[15%] p-3 text-left">Status</th>
                                <th class="w-[20%] p-3 text-left">Metode</th>
                                <th class="w-[20%] p-3 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                                <tr class="border-b">
                                    <td class="p-3">
                                        <div class="text-sm text-gray-500 dark:text-gray-300 max-w-xs">
                                            @foreach(explode(',', $itemsList) as $item)
                                                • {{ trim($item) }}<br>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="p-3">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td class="p-3">
                                        <div class="font-semibold py-2 px-4 rounded-full w-min text-sm
                                            {{ $payment->status === 'pending' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                            {{ $payment->status === 'paid' ? 'bg-green-200 text-green-800' : '' }}
                                            {{ $payment->status === 'failed' ? 'bg-red-200 text-red-800' : '' }}
                                        ">
                                            {{ ucfirst($payment->status) }}
                                        </div>
                                    </td>
                                    <td class="p-3">
                                        @if ($payment->status === 'pending')
                                            <form action="{{ route('students.updatePaymentMethod', ['id' => $student->id_student, 'id_payment' => $payment->id_payment]) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <select name="methode" class="border rounded px-2 py-1 text-sm bg-transparent">
                                                    <option class="bg-white dark:bg-gray-700" value="bank" {{ $payment->methode === 'bank' ? 'selected' : '' }}>Bank</option>
                                                    <option class="bg-white dark:bg-gray-700" value="e-wallet" {{ $payment->methode === 'e-wallet' ? 'selected' : '' }}>E-Wallet</option>
                                                    <option class="bg-white dark:bg-gray-700" value="qris" {{ $payment->methode === 'qris' ? 'selected' : '' }}>QRIS</option>
                                                </select>
                                                <button type="submit" class="ml-2 bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600 text-sm">
                                                    Simpan
                                                </button>
                                            </form>
                                        @else
                                            <p class="text-sm">{{ $payment->methode }}</p>
                                        @endif
                                    </td>
                                    <td class="p-3">
                                        @if ($payment->status === 'pending')
                                            <div class="flex items-center gap-2">
                                                @php
                                                    $waNumber = '6282314335094';
                                                    $waMessage = urlencode(
                                                        "Saya ingin melakukan pembayaran SIGMA dengan data seperti berikut:\n".
                                                        "ID User: {$payment->student->user->id_user}\n" .
                                                        "ID Student: {$payment->id_student}\n" .
                                                        "Nama Student: {$payment->student->full_name}\n" .
                                                        "Items: " . $itemsList . "\n" .
                                                        "Total Price: Rp " . number_format($payment->amount, 0, ',', '.') . "\n" .
                                                        "Metode Payment: {$payment->methode}"
                                                    );
                                                    $waLink = "https://wa.me/{$waNumber}?text={$waMessage}";
                                                @endphp
                                                
                                                <a href="{{ $waLink }}" target="_blank"
                                                   class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600 text-sm">
                                                    Pay Now
                                                </a>
                                                
                                                <form action="{{ route('students.destroyPayment', ['id' => $student->id_student, 'id_payment' => $payment->id_payment]) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin mau cancel payment ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600 text-sm">
                                                        Cancel
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                                            
                <!-- Cards untuk Mobile -->
                <div class="lg:hidden space-y-4">
                    @foreach($payments as $payment)
                        <div class="bg-white dark:bg-gray-800 dark:text-[#FEFCFF] shadow rounded-lg p-4">
                            <div class="space-y-3">
                                <!-- Items -->
                                <div>
                                    <h3 class="font-semibold mb-1">Items:</h3>
                                    <div class="text-sm pl-2">
                                        @foreach(explode(',', $itemsList) as $item)
                                            • {{ trim($item) }}<br>
                                        @endforeach
                                    </div>
                                </div>
                                            
                                <!-- Total Price -->
                                <div>
                                    <h3 class="font-semibold">Total Price:</h3>
                                    <p class="text-sm">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                                </div>
                                            
                                <!-- Status -->
                                <div>
                                    <h3 class="font-semibold">Status:</h3>
                                    <span class="font-semibold py-1 px-3 rounded-full text-xs
                                        {{ $payment->status === 'pending' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                        {{ $payment->status === 'paid' ? 'bg-green-200 text-green-800' : '' }}
                                        {{ $payment->status === 'failed' ? 'bg-red-200 text-red-800' : '' }}
                                    ">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </div>
                                            
                                <!-- Metode -->
                                <div>
                                    <h3 class="font-semibold">Metode:</h3>
                                    @if ($payment->status === 'pending')
                                        <form action="{{ route('students.updatePaymentMethod', ['id' => $student->id_student, 'id_payment' => $payment->id_payment]) }}" method="POST" class="mt-2">
                                            @csrf
                                            @method('PUT')
                                            <select name="methode" class="w-full border rounded px-2 py-1 text-sm mb-2 bg-transparent">
                                                <option class="bg-white dark:bg-gray-800" value="bank" {{ $payment->methode === 'bank' ? 'selected' : '' }}>Bank</option>
                                                <option class="bg-white dark:bg-gray-800" value="e-wallet" {{ $payment->methode === 'e-wallet' ? 'selected' : '' }}>E-Wallet</option>
                                                <option class="bg-white dark:bg-gray-800" value="qris" {{ $payment->methode === 'qris' ? 'selected' : '' }}>QRIS</option>
                                            </select>
                                            <button type="submit" class="w-full bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600 text-sm">
                                                Simpan Metode
                                            </button>
                                        </form>
                                    @else
                                        <p class="text-sm text-gray-600">{{ $payment->methode }}</p>
                                    @endif
                                </div>
                                            
                                <!-- Aksi -->
                                @if ($payment->status === 'pending')
                                    <div class="flex gap-2 pt-2">
                                        @php
                                            $waNumber = '6282314335094';
                                            $waMessage = urlencode(
                                                "Saya ingin melakukan pembayaran SIGMA dengan data seperti berikut:\n".
                                                "ID User: {$payment->student->user->id_user}\n" .
                                                "ID Student: {$payment->id_student}\n" .
                                                "Nama Student: {$payment->student->full_name}\n" .
                                                "Items: " . $itemsList . "\n" .
                                                "Total Price: Rp " . number_format($payment->amount, 0, ',', '.') . "\n" .
                                                "Metode Payment: {$payment->methode}"
                                            );
                                            $waLink = "https://wa.me/{$waNumber}?text={$waMessage}";
                                        @endphp
                                        <a href="{{ $waLink }}" target="_blank" class="flex-1 bg-green-500 text-white px-2 py-2 rounded hover:bg-green-600 text-sm text-center">
                                            Pay Now
                                        </a>
                                        <form action="{{ route('students.destroyPayment', ['id' => $student->id_student, 'id_payment' => $payment->id_payment]) }}" method="POST" onsubmit="return confirm('Yakin mau cancel payment ini?')" class="flex-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full bg-red-500 text-white px-2 py-2 rounded hover:bg-red-600 text-sm">
                                                Cancel
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
                                        
            <!-- Riwayat Transaksi -->
            <div class="mt-8 lg:mt-10 bg-white dark:bg-gray-950 dark:text-[#FEFCFF] rounded-lg overflow-hidden mx-4 lg:mx-6">
                <h2 class="text-lg lg:text-xl font-bold p-4 border-b">Riwayat Transaksi</h2>
                                        
                <!-- Desktop Table -->
                <div class="hidden lg:block">
                    <table class="w-full table-auto">
                        <thead class="bg-gray-200 dark:bg-gray-800">
                            <tr>
                                <th class="w-[40%] p-3 text-left">Items</th>
                                <th class="w-[20%] p-3 text-left">Total Price</th>
                                <th class="w-[20%] p-3 text-left">Status</th>
                                <th class="w-[20%] p-3 text-left">Metode</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($histories as $history)
                                <tr class="border-b bg-gray-50 dark:bg-gray-700">
                                    <td class="p-3">
                                        <div class="text-sm max-w-xs">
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-3 text-center text-gray-500 dark:bg-gray-300">Tidak ada riwayat transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                                        
                <!-- Mobile Cards -->
                <div class="lg:hidden space-y-4 p-4">
                    @forelse($histories as $history)
                        <div class="bg-gray-50 dark:bg-gray-800 dark:text-[#FEFCFF] rounded-lg p-4 shadow">
                            <div class="space-y-3">
                                <!-- Items -->
                                <div>
                                    <h3 class="font-semibold mb-1">Items:</h3>
                                    <div class="text-sm pl-2">
                                        @foreach(explode(',', $history->name_item) as $item)
                                            • {{ trim($item) }}<br>
                                        @endforeach
                                    </div>
                                </div>
                                        
                                <!-- Total Price -->
                                <div>
                                    <h3 class="font-semibold">Total Price:</h3>
                                    <p class="text-sm">Rp {{ number_format($history->total_payment, 0, ',', '.') }}</p>
                                </div>
                                        
                                <!-- Status -->
                                <div>
                                    <h3 class="font-semibold">Status:</h3>
                                    <span class="font-semibold py-1 px-3 rounded-full text-xs
                                        {{ $history->status === 'pending' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                        {{ $history->status === 'paid' ? 'bg-green-200 text-green-800' : '' }}
                                        {{ $history->status === 'failed' ? 'bg-red-200 text-red-800' : '' }}
                                    ">
                                        {{ ucfirst($history->status) }}
                                    </span>
                                </div>
                                        
                                <!-- Metode -->
                                <div>
                                    <h3 class="font-semibold">Metode:</h3>
                                    <p class="text-sm">{{ $history->methode }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-gray-500 dark:text-gray-300 py-4">
                            Tidak ada riwayat transaksi.
                        </div>
                    @endforelse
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
    document.querySelectorAll('form[action*="destroyPayment"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (confirm('Apakah Anda yakin ingin membatalkan pembayaran ini?')) {
                this.submit();
            }
        });
    });
    </script>
</body>
</html>