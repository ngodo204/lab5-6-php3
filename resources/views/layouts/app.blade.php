<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Movie Manager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-indigo-600 shadow text-white">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('movies.index') }}" class="text-xl font-semibold hover:underline">🎬 Movie Manager</a>
            <div>
                <a href="{{ route('movies.create') }}" class="bg-white text-indigo-600 font-medium px-4 py-2 rounded hover:bg-indigo-100 transition">+ Thêm phim</a>
            </div>
        </div>
    </nav>

    {{-- Nội dung --}}
    <main class="flex-grow">
        <div class="max-w-6xl mx-auto py-8 px-4">
            {{-- Flash message --}}
            @if(session('success'))
                <div class="mb-4 bg-green-100 text-green-800 px-4 py-3 rounded shadow">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Nội dung chính --}}
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t text-center text-gray-500 py-4 text-sm">
        &copy; {{ date('Y') }} Laravel Movie Manager. Developed by <a href="#" class="text-indigo-600 hover:underline">Bạn</a>.
    </footer>

</body>
</html>
