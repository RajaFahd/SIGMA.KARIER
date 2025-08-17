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
    <title>SIGMA-Company</title>
</head>
<body class="bg-gray-50 font-['Poppins']">
    <div class="flex">
        @include('company.template.sidebar')
        
        <!-- Main Content -->
        <main class="flex-1 p-6 ml-64 min-h-screen" x-data="{ showSuccess: false, showError: false, message: '' }">
            @include('company.template.navbar')
            <!-- Success/Error Alerts -->
            <div x-show="showSuccess" x-transition class="fixed top-4 right-4 z-50 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg w-full max-w-xs">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <strong class="font-semibold">Success!</strong>
                        <span x-text="message" class="block sm:inline"></span>
                    </div>
                    <button @click="showSuccess = false" class="ml-4 text-green-500 hover:text-green-700">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div x-show="showError" x-transition class="fixed top-4 right-4 z-50 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-lg w-full max-w-xs">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <strong class="font-semibold">Error!</strong>
                        <span x-text="message" class="block sm:inline"></span>
                    </div>
                    <button @click="showError = false" class="ml-4 text-red-500 hover:text-red-700">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Connection List Section -->
            <div class="max-w-6xl mx-auto">
                <!-- Header -->
                <div class="flex justify-between items-center my-8">
                    <h1 class="text-2xl font-bold text-gray-800">Student Connections</h1>
                    <div class="text-sm text-gray-500">
                        Showing {{ $connections->count() }} connection(s)
                    </div>
                </div>

                <!-- Connections Table -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <!-- Table Header -->
                    <div class="grid grid-cols-12 bg-gray-50 px-6 py-4 text-sm font-medium text-gray-500 uppercase tracking-wider">
                        <div class="col-span-6">Student</div>
                        <div class="col-span-4">Status</div>
                        <div class="col-span-2 text-right">Action</div>
                    </div>

                    <!-- Connections List -->
                    <div class="divide-y divide-gray-200">
                        @foreach ($connections as $connection)
                        <div class="grid grid-cols-12 px-6 py-4 hover:bg-gray-50 transition-colors duration-150 ">
                            <div class="col-span-6 flex items-center" >
                                <div class="flex-shrink-0 h-10 w-10 bg-gray-100 rounded-full flex items-center justify-center mr-4 overflow-hidden">
                                    @if($connection->student->img)
                                    <img src="{{ asset('storage/'.$connection->student->img) }}" alt="{{ $connection->student->full_name }}" class="h-full w-full object-cover">
                                    @else
                                    <i class="fas fa-user-graduate text-gray-400"></i>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $connection->student->full_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $connection->student->university }}</div>
                                    <a href="{{ route('companies.showDetail', ['id' => $company->id_company, 'studentId' => $connection->student->id_student]) }}" class="text-blue-600">Detail</a>
                                </div>
                            </div>
                            <div class="col-span-4 flex items-center">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'connected' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800'
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusClasses[strtolower($connection->status)] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($connection->status) }}
                                </span>
                            </div>
                            <div class="col-span-2 flex items-center justify-end space-x-2">
                                @if($connection->status == 'pending' 
                                    && $connection->id_company == $company->id_company
                                    && $connection->requested_by === 'student')
                                    <form method="POST" action="{{ route('companies.acceptConnection', ['id' => $company->id_company, 'connection' => $connection->id_connection]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-green-600 hover:text-green-900">
                                            <i class="fas fa-check"></i> Accept
                                        </button>
                                    </form>
                                @endif
                                <form 
                                    method="POST"
                                    x-data="{
                                        deleteConnection() {
                                            if (confirm('Are you sure you want to remove this connection?')) {
                                                fetch('{{ route('companies.destroyConnection', [
                                                    'id' => $company->id_company,
                                                    'connection' => $connection->id_connection
                                                ]) }}', {
                                                    method: 'DELETE',
                                                    headers: {
                                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                        'Accept': 'application/json',
                                                        'Content-Type': 'application/json'
                                                    }
                                                })
                                                .then(res => res.json())
                                                .then(data => {
                                                    if (data.success) {
                                                        message = data.message;
                                                        showSuccess = true;
                                                        setTimeout(() => { showSuccess = false; location.reload(); }, 1500);
                                                    } else {
                                                        message = data.message || 'Failed to remove connection.';
                                                        showError = true;
                                                        setTimeout(() => { showError = false; }, 3000);
                                                    }
                                                })
                                                .catch(() => {
                                                    message = 'An error occurred while removing the connection.';
                                                    showError = true;
                                                    setTimeout(() => { showError = false; }, 3000);
                                                });
                                            }
                                        }
                                    }"
                                    @submit.prevent="deleteConnection"
                                    class="inline"
                                >
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash-alt"></i> Remove
                                    </button>
                                </form>

                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Empty State -->
                @if($connections->count() === 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                    <div class="mx-auto h-24 w-24 text-gray-400 mb-4">
                        <i class="fas fa-user-graduate text-5xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">No student connections yet</h3>
                    <p class="text-gray-500 mb-6">You haven't received any connection requests from students yet.</p>
                    <a href="{{ route('companies.showConnection', ['id' => $company->id_company]) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Browse Students
                    </a>
                </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>