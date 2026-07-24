<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $search = $request->input('search'); // Mengambil input dari name="search"

        $notes = $user->notes()
            ->when($search, function ($query, $search) {
                // Logika pencarian: cari di judul ATAU isi catatan
                return $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(4)
            ->withQueryString(); // Agar saat pindah halaman (pagination), hasil search tidak hilang

        $totalNotes = $user->notes()->count();
        $notesToday = $user->notes()->whereDate('created_at', now()->today())->count();

        return view('dashboard', compact('notes', 'totalNotes', 'notesToday', 'search'));
    }

    // 2. Menampilkan halaman form tambah catatan
    public function create()
    {
        return view('notes.create');
    }

    // 3. Menyimpan data catatan baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'mood' => 'nullable|string',
            'category' => 'required|string',
            'date' => 'required|date',
        ]);

        // Gunakan $request->input('content') bukan $request->content
        auth()->user()->notes()->create([
            'title' => $request->input('title'),
            'content' => $request->input('content'), 
            'mood' => $request->input('mood'),
            'category' => $request->input('category'),
            'date' => $request->input('date'),
        ]);

        return redirect()->route('dashboard')->with('success', 'Catatan berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Note $note)
    {
        return view('notes.show', compact('note'));
    }

    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'mood' => 'nullable|string',
            'category' => 'required|string',
        ]);

        $note->update([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'mood' => $request->input('mood'),
            'category' => $request->input('category'),
        ]);

        return redirect()->route('dashboard')->with('success', 'Catatan berhasil diupdate!');
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return redirect()->route('dashboard')->with('success', 'Catatan berhasil dihapus!');
    }
}
