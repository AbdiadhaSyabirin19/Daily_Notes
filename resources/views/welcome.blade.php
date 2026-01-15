<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DailyNotes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-white">
    <nav class="flex justify-between items-center px-12 py-6">
        <div class="text-2xl font-bold italic text-gray-800">DailyNotes</div>
        <div class="space-x-6">
            <a href="{{ route('register') }}" class="font-bold text-gray-700 hover:text-indigo-600 uppercase text-sm tracking-widest">Register</a>
            <a href="{{ route('login') }}" class="font-bold text-gray-700 hover:text-indigo-600 uppercase text-sm tracking-widest">Login</a>
        </div>
    </nav>

    <div class="flex flex-col md:flex-row items-center justify-between px-12 mt-10 max-w-7xl mx-auto">
        <div class="w-full md:w-1/2 flex justify-center">
            <img src="https://img.freepik.com/free-vector/diary-concept-illustration_114360-3754.jpg" alt="Journaling Illustration" class="w-4/5">
        </div>

        <div class="w-full md:w-1/2 text-right">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight">
                Tempat aman untuk menulis cerita harianmu
            </h1>
            <p class="mt-4 text-gray-500 text-lg">
                Simpan kenangan, lacak mood, hidup lebih sadar
            </p>
            <div class="mt-8">
                <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-4 bg-indigo-600 text-white font-bold rounded-md hover:bg-indigo-700 transition">
                    Mulai Menulis Sekarang
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</body>
</html>