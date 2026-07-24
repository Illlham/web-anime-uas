<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Anime;
use App\Models\Episode;

class EpisodeController extends Controller
{
    public function store(Request $request, Anime $anime)
    {
        // 1. Validasi input form
        $validatedData = $request->validate([
            'episode_number' => 'required|integer|min:1',
            'title' => 'required|string|max:255', // Contoh: "Episode 1"
            'watch_link' => 'required|url',       // Harus format link yang valid

        ]);

        // 2. Tambahkan anime_id ke dalam data yang akan disimpan
        $validatedData['anime_id'] = $anime->id;

        // 3. Simpan ke tabel episodes
        Episode::create($validatedData);
        

        // 4. Kembalikan halaman dengan memunculkan notifikasi sukses
        return back()->with('success', 'Episode berhasil ditambahkan!');
    }

    // Fungsi untuk menghapus episode
    public function destroy(Episode $episode)
    {
        // Hapus data episode dari database
        $episode->delete();

        // Kembalikan ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Episode berhasil dihapus!');
    }
}
