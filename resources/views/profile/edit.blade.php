<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-xs font-bold text-gray-500 uppercase tracking-widest mb-6 hover:text-indigo-600">
                < Kembali Ke Dashboard
            </a>

            <div class="bg-white border-2 border-indigo-100 rounded-lg p-8 flex items-center space-x-8 mb-10 w-fit pr-24 shadow-sm">
                <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center text-gray-400 border-2 border-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15a2.25 2.25 0 0 0 2.25-2.25V9.574c0-1.067-.75-1.994-1.802-2.169a48.323 48.323 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 leading-tight">{{ Auth::user()->name }}</h2>
                    <p class="text-sm text-gray-500 font-medium">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <div class="mb-12">
                <h3 class="text-md font-bold text-gray-800 mb-4">Pengaturan Akun</h3>
                <hr class="mb-8 border-gray-200">
                
                <div class="space-y-6 max-w-lg">
                    <div class="flex items-center">
                        <p class="w-32 text-sm font-bold text-gray-800">Username</p>
                        <p class="text-sm text-gray-600 font-medium">: {{ Auth::user()->name }}</p>
                    </div>
                    <div class="flex items-center">
                        <p class="w-32 text-sm font-bold text-gray-800">Email</p>
                        <p class="text-sm text-gray-600 font-medium">: {{ Auth::user()->email }}</p>
                    </div>
                    <div class="flex items-center">
                        <p class="w-32 text-sm font-bold text-gray-800">Password</p>
                        <p class="text-sm text-gray-600 font-medium">: A****23</p>
                    </div>
                </div>
            </div>

            <div class="mb-12">
                <h3 class="text-md font-bold text-gray-800 mb-4">Preferensi</h3>
                <hr class="mb-8 border-gray-200">
                
                <div class="flex items-center">
                    <p class="w-32 text-sm font-bold text-gray-800 uppercase tracking-widest">Mode</p>
                    <div class="bg-black rounded-full px-4 py-2 flex items-center space-x-3">
                        <span class="text-white text-xs">☀️</span>
                        <div class="w-4 h-4 bg-white rounded-full"></div>
                        <span class="text-white text-xs">🌙</span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-10 py-3 bg-indigo-600 text-white font-bold rounded-xl text-xs uppercase tracking-widest shadow-lg shadow-indigo-200 transition hover:bg-indigo-700">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>