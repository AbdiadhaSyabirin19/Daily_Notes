<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen font-sans">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-xs font-bold text-gray-500 uppercase tracking-widest mb-6 hover:text-indigo-600 transition">
                <span class="mr-2"> < </span> Kembali Ke Dashboard
            </a>

            <div class="bg-white p-6 sm:p-10 rounded-2xl shadow-sm border border-indigo-100">
                <form action="{{ route('notes.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="date" value="{{ date('Y-m-d') }}">

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-800 mb-3">Judul Catatan</label>
                        <input type="text" name="title" class="w-full bg-white border-2 border-indigo-50 rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-400 transition" placeholder="Masukkan judul..." required>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-800 mb-3">Deskripsi Catatan</label>
                        <textarea name="content" rows="8" class="w-full bg-white border-2 border-indigo-50 rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-400 transition" placeholder="Tulis ceritamu di sini..." required></textarea>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-800 mb-3">Mood Hari Ini</label>
                        <div class="flex space-x-4">
                            @foreach(['😊', '😐', '😢', '😡', '😴'] as $emoji)
                            <label class="cursor-pointer">
                                <input type="radio" name="mood" value="{{ $emoji }}" class="hidden peer" {{ $loop->first ? 'checked' : '' }}>
                                <div class="w-12 h-12 flex items-center justify-center text-2xl bg-white border-2 border-indigo-50 rounded-xl peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition shadow-sm">
                                    {{ $emoji }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-10">
                        <label class="block text-sm font-bold text-gray-800 mb-3">Category/Tag</label>
                        <input type="text" name="category" value="Pribadi" class="w-full bg-white border-2 border-indigo-50 rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-400 transition">
                    </div>

                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('dashboard') }}" class="px-10 py-3 bg-gray-200 text-gray-500 font-bold rounded-xl text-xs uppercase tracking-widest hover:bg-gray-300 transition">
                            Batal
                        </a>
                        <button type="submit" class="px-12 py-3 bg-indigo-600 text-white font-bold rounded-xl text-xs uppercase tracking-widest hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>