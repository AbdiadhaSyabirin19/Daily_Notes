<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-xl font-bold text-gray-800">➕ Daftar akun baru</h2>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Username</label>
            <x-text-input class="block mt-1 w-full border-none bg-gray-100 rounded-lg p-3" type="text" name="name" placeholder="Enter your username" required />
        </div>

        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Email</label>
            <x-text-input class="block mt-1 w-full border-none bg-gray-100 rounded-lg p-3" type="email" name="email" placeholder="Enter your email" required />
        </div>

        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Password</label>
            <x-text-input class="block mt-1 w-full border-none bg-gray-100 rounded-lg p-3" type="password" name="password" placeholder="Enter your password" required />
        </div>

        <div class="mb-6">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Confirm Password</label>
            <x-text-input class="block mt-1 w-full border-none bg-gray-100 rounded-lg p-3" type="password" name="password_confirmation" placeholder="Enter your password" required />
        </div>

        <button class="w-full bg-indigo-600 text-white font-bold py-3 rounded-lg hover:bg-indigo-700 uppercase tracking-widest text-sm">
            Register
        </button>

        <div class="mt-8 text-center text-sm font-bold text-gray-800">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 underline">Login Sekarang</a>
        </div>
    </form>
</x-guest-layout>