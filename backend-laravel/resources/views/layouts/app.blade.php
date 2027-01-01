<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventFlow QR</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen">
    <nav class="bg-indigo-600 text-white shadow-md">
        <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('events.index') }}" class="font-bold text-xl tracking-wide">
                EventFlow QR
            </a>
            <a href="{{ route('events.create') }}"
                class="bg-white text-indigo-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-50">
                + Buat Acara
            </a>
            <a href="{{ route('scanner') }}" class="text-white hover:underline text-sm font-medium mr-4">
                Scan QR
            </a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-8">
        {{-- Menampilkan pesan sukses atau error dari Controller --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>

</html>