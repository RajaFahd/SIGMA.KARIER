<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo/logo_s.png') }}" type="image/png">
    <style>
      body {
        font-family: 'Poppins', sans-serif;
      }
    </style>
    <title>SIGMA-Admin</title>
</head>
<body class="bg-[#FEFCFF]">
<div class="flex">
    @include('admin.template.sidebar')

    <main class="flex-1 p-6 ml-0 lg:ml-64">
        <h1 class="text-2xl font-bold mb-6 ">Add Honor</h1>
        <form action="{{ route('admin.honors.store', ['id' => $admin->id_admin]) }}" method="POST" class="bg-white p-6 rounded-lg shadow">
            @csrf
            <div class="mb-4">
                <label class="block mb-1">Mentor</label>
                <select name="id_mentor" required class="border rounded w-full px-3 py-2">
                    <option value="">Select Mentor</option>
                    @foreach($mentors as $mentor)
                        <option value="{{ $mentor->id_mentor }}">{{ $mentor->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Title</label>
                <input type="text" name="title" class="border rounded w-full px-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Description</label>
                <textarea name="desc" class="border rounded w-full px-3 py-2" required></textarea>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Date Awarded</label>
                <input type="date" name="date_awarded" class="border rounded w-full px-3 py-2" required>
            </div>
            <button class="bg-[#00189D] text-white px-4 py-2 rounded relative z-50">Save</button>
        </form>
    </main>
</div>
</body>
</html>