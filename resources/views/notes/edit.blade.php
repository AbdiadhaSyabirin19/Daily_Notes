<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-xs font-bold text-gray-500 uppercase tracking-widest mb-6 hover:text-indigo-600">
                < Kembali Ke Dashboard
            </a>

            <div class="bg-white p-6 sm:p-10 rounded-2xl shadow-sm border border-indigo-100">
                <form action="{{ route('notes.update', $note) }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-800 mb-3">Judul Catatan</label>
                        <input type="text" name="title" value="{{ $note->title }}" class="w-full bg-white border-2 border-indigo-50 rounded-xl px-4 py-3 focus:border-indigo-400 transition font-bold uppercase tracking-widest">
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-800 mb-3">Deskripsi Catatan</label>
                        <textarea name="content" rows="10" class="w-full bg-white border-2 border-indigo-50 rounded-xl px-4 py-3 focus:border-indigo-400 transition text-sm">{{ $note->content }}</textarea>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-800 mb-3">Mood Hari Ini</label>
                        <div class="flex space-x-4">
                            @foreach(['😊', '😐', '😢', '😡', '😴'] as $emoji)
                            <label class="cursor-pointer">
                                <input type="radio" name="mood" value="{{ $emoji }}" class="hidden peer" {{ $note->mood == $emoji ? 'checked' : '' }}>
                                <div class="w-12 h-12 flex items-center justify-center text-2xl bg-white border-2 border-indigo-50 rounded-xl peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition shadow-sm">
                                    {{ $emoji }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-10">
                        <label class="block text-sm font-bold text-gray-800 mb-3">Category/Tag</label>
                        <input type="text" name="category" value="{{ $note->category }}" class="w-full bg-white border-2 border-indigo-50 rounded-xl px-4 py-3 focus:border-indigo-400 transition">
                    </div>

                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('dashboard') }}" class="px-10 py-3 bg-gray-200 text-gray-500 font-bold rounded-xl text-xs uppercase tracking-widest">Batal</a>
                        <button type="submit" class="px-12 py-3 bg-indigo-600 text-white font-bold rounded-xl text-xs uppercase tracking-widest shadow-lg shadow-indigo-200">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>