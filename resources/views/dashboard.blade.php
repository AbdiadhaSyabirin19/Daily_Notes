<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 text-center">
            
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Halo, {{ Auth::user()->name }}! 👋</h1>
            <p class="text-sm text-gray-500 mb-8">Selamat datang kembali di ruang ceritamu. Yuk, lanjutkan atau mulai catatan baru hari ini!</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8 max-w-lg mx-auto">
                <div class="bg-white p-6 rounded-xl border-2 border-indigo-100 flex items-center space-x-4 shadow-sm">
                    <div class="bg-indigo-50 p-3 rounded-lg">
                         <span class="text-2xl">📋</span>
                    </div>
                    <div class="text-left">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total</p>
                        <p class="text-lg font-bold text-gray-800">{{ $totalNotes }} Catatan</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl border-2 border-indigo-100 flex items-center space-x-4 shadow-sm">
                    <div class="bg-green-50 p-3 rounded-lg">
                        <span class="text-2xl">✅</span>
                    </div>
                    <div class="text-left">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Hari Ini</p>
                        <p class="text-lg font-bold text-gray-800">{{ $notesToday }} Catatan</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('notes.create') }}" class="inline-flex items-center px-8 py-3 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition uppercase tracking-widest text-xs shadow-lg shadow-indigo-200 mb-12">
                + Tambah Catatan Baru
            </a>

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <h2 class="text-lg font-bold text-gray-800 font-sans">Catatan Terakhir</h2>
                
                <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto items-stretch sm:items-center">
                    <form action="{{ route('dashboard') }}" method="GET" class="relative w-full sm:w-auto">
                        <input type="text" 
                            name="search" 
                            value="{{ request('search') }}" 
                            placeholder="Cari catatan..." 
                            class="bg-white border-2 border-indigo-100 rounded-lg px-4 py-2 pl-10 text-sm focus:outline-none focus:border-indigo-400 w-full sm:w-64 transition shadow-sm">
                        
                        <button type="submit" class="absolute left-3 top-2.5 text-gray-400 hover:text-indigo-600">
                            🔍
                        </button>

                        @if(request('search'))
                            <div class="mb-4 text-left">
                                <p class="text-sm text-gray-500 italic">
                                    Menampilkan hasil pencarian untuk: <span class="font-bold text-indigo-600">"{{ request('search') }}"</span>
                                </p>
                            </div>
                        @endif
                    </form>

                    <button class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-bold flex items-center justify-center hover:bg-gray-300 transition whitespace-nowrap">
                        Filter : Semua
                    </button>
                </div>
            </div>

            <div class="space-y-4">
                @forelse($notes as $note)
                <div class="bg-white p-6 rounded-xl border-2 border-indigo-50 text-left relative shadow-sm hover:border-indigo-200 transition">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-md font-extrabold text-gray-800 uppercase tracking-widest">{{ $note->title }}</h3>
                        <div class="flex space-x-4 text-gray-400">
                            <a href="{{ route('notes.show', $note) }}" class="hover:text-indigo-600 transition">👁️</a>
                            
                            <a href="{{ route('notes.edit', $note) }}" class="hover:text-indigo-600 transition">✏️</a>
                            
                            <form action="{{ route('notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="hover:text-red-500 transition">🗑️</button>
                            </form>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 pt-4">
                        <p class="text-xs text-gray-400 mb-1 font-bold">Mood : Happy {{ $note->mood }}</p>
                        <p class="text-xs text-gray-400 mb-3">{{ $note->date }}</p>
                        <p class="text-sm text-gray-600 line-clamp-2">{{ $note->content }}</p>
                    </div>
                </div>
                @empty
                <div class="bg-white p-10 rounded-xl border-2 border-dashed border-gray-200 text-gray-400 italic">
                    Belum ada catatan hari ini.
                </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $notes->links() }}
            </div>
        </div>
    </div>
</x-app-layout>