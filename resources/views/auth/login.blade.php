<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-xl font-bold text-gray-800">✨ Selamat datang kembali</h2>
        <p class="text-sm text-gray-500 mt-2 text-balance text-center">Senang melihatmu lagi. Yuk, lanjutkan cerita dan catatan harianmu hari ini.</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Email</label>
            <x-text-input id="email" class="block mt-1 w-full border-none bg-gray-100 rounded-lg p-3" type="email" name="email" placeholder="xxxxx@gmail.com" required autofocus />
        </div>

        <div class="mb-6 relative">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Password</label>
            <x-text-input id="password" class="block mt-1 w-full border-none bg-gray-100 rounded-lg p-3" type="password" name="password" placeholder="xxxxxxxxxxxxxxx" required />
        </div>

        <div class="mt-8">
            <button class="w-full bg-indigo-600 text-white font-bold py-3 rounded-lg hover:bg-indigo-700 uppercase tracking-widest text-sm shadow-lg shadow-indigo-200">
                Login
            </button>
        </div>

        <div class="mt-8 text-center">
            <p class="text-sm font-bold text-gray-800">
                Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600 underline">Daftar sekarang</a>
            </p>
        </div>
    </form>
</x-guest-layout>