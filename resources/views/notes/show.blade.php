<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <a href="{{ route('dashboard') }}" class="text-xs font-bold text-gray-500 uppercase tracking-widest hover:text-indigo-600 transition">
                    < Kembali Ke Dashboard
                </a>
                <div class="flex space-x-3">
                    <a href="{{ route('notes.edit', $note) }}" class="p-2 bg-white border border-gray-200 rounded-lg shadow-sm hover:text-indigo-600">✏️</a>
                    <form action="{{ route('notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Hapus catatan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-2 bg-white border border-gray-200 rounded-lg shadow-sm hover:text-red-500">🗑️</button>
                    </form>
                </div>
            </div>

            <div class="bg-white p-6 sm:p-12 rounded-2xl shadow-sm border border-indigo-100 min-h-[500px] flex flex-col justify-between">
                <div>
                    <div class="text-center mb-10">
                        <h1 class="text-2xl font-extrabold text-gray-800 uppercase tracking-widest mb-2">{{ $note->title }}</h1>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">
                            {{ \Carbon\Carbon::parse($note->date)->format('l, d F Y') }} | {{ $note->mood }} Happy
                        </p>
                        <hr class="mt-6 border-gray-100">
                    </div>

                    <div class="prose max-w-none text-gray-700 leading-relaxed whitespace-pre-line text-sm">
                        {!! nl2br(e($note->content)) !!}
                    </div>
                </div>

                <div class="mt-12 pt-6 border-t border-gray-100 text-right">
                    <p class="text-sm font-bold text-gray-800 uppercase tracking-widest">Tags: #{{ $note->category }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>