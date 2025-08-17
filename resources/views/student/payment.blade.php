<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
      body {
        font-family: 'Poppins', sans-serif;
      }
    </style>
    <title>SIGMA-Student</title>
</head>
<body class="bg-[#FEFCFF] font-['Poppins']">
    <div class="flex">
        @include('student.template.sidebar')
        <main class="flex-1 p-6 ml-64">
            @include('student.template.navbar')
            <div class="container mx-auto py-8">
                <h1 class="text-2xl font-bold mb-6">Riwayat Pembayaran</h1>

                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <table class="w-full table-auto">
                        <thead class="bg-gray-200">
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
                                        <div class="text-sm text-gray-500 max-w-xs">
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
                                                <select name="methode" class="border rounded px-2 py-1">
                                                    <option value="bank" {{ $payment->methode === 'bank' ? 'selected' : '' }}>Bank</option>
                                                    <option value="e-wallet" {{ $payment->methode === 'e-wallet' ? 'selected' : '' }}>E-Wallet</option>
                                                    <option value="qris" {{ $payment->methode === 'qris' ? 'selected' : '' }}>QRIS</option>
                                                </select>
                                                <button type="submit" class="ml-2 bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                                    Simpan
                                                </button>
                                            </form>
                                        @else
                                            <p>{{ $payment->methode }}</p>
                                        @endif
                                    </td>
                                    <td class="p-3 flex gap-3 my-1">
                                        <div class="my-auto">
                                            @if ($payment->status === 'pending')
                                                @php
                                                    $waNumber = '6282262266094'; // Nomor WA admin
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
                                                <a href="{{ $waLink }}" target="_blank" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                                                    Pay Now
                                                </a>
                                            @endif
                                        </div>
                                        <div class="my-auto">
                                            @if ($payment->status === 'pending')
                                                <form action="{{ route('students.destroyPayment', ['id' => $student->id_student, 'id_payment' => $payment->id_payment]) }}" method="POST" onsubmit="return confirm('Yakin mau cancel payment ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Cancel</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Table Transaction Histories --}}
            <div class="mt-10 bg-white shadow rounded-lg overflow-hidden">
                <h2 class="text-xl font-bold p-4 border-b">Riwayat Transaksi</h2>
                <table class="w-full table-auto">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="w-[30%] p-3 text-left">Items</th>
                            <th class="w-[15%] p-3 text-left">Total Price</th>
                            <th class="w-[15%] p-3 text-left">Status</th>
                            <th class="w-[20%] p-3 text-left">Metode</th>
                            <th class="w-[20%] p-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($histories as $history)
                            <tr class="border-b bg-gray-50">
                                <td class="p-3">
                                    <div class="text-sm text-gray-500 max-w-xs">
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
                                    <form action="{{ route('students.destroyHistory', ['id' => $student->id_student, 'id_history' => $history->id_history]) }}" method="POST" onsubmit="return confirm('Yakin mau hapus riwayat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-3 text-center text-gray-500">Tidak ada riwayat transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    <script>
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