<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Anime;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class AnimeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Mengambil data anime dari database, urutkan dari yang terbaru
        $animes = Anime::when($search, function ($query, $search) {
        return $query->where('title', 'like', '%' . $search . '%');
        })->latest()->paginate(10);

        // Mengirim data ke tampilan (view)
        return view('admin.animes.index', compact('animes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.animes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        // 1. Validasi input dari form
        $request->validate([
            'title'       => 'required|string|max:255',
            'genre'       => 'required|string|max:255',
            'synopsis'    => 'required',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', // Maksimal 2MB
        ]);

        // 2. Proses unggah foto ke folder 'storage/app/public/covers'
        $imagePath = $request->file('cover_image')->store('covers', 'public');

        // 3. Simpan data ke database
        Anime::create([
            'title'       => $request->title,
            'genre'       => $request->genre,
            'synopsis'    => $request->synopsis,
            'cover_image' => $imagePath,
        ]);

        // 4. Arahkan kembali ke dashboard dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'Data anime berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Anime $anime)
    {
        // Mengambil semua episode yang dimiliki anime ini
    $episodes = $anime->episodes()->orderBy('episode_number', 'asc')->get();
    
    // Tampilkan halaman khusus kelola episode
    return view('admin.animes.show', compact('anime', 'episodes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Anime $anime)
    {
        return view('admin.animes.edit', compact('anime'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Anime $anime)
    {
        // 1. Validasi inputan baru
    $validatedData = $request->validate([
        'title' => 'required|string|max:255',
        'genre' => 'required|string|max:255',
        'synopsis' => 'required',
        'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Boleh kosong jika tidak ingin ganti gambar
    ]);

    // 2. Cek apakah admin mengunggah gambar baru
    if ($request->hasFile('cover_image')) {
        // Hapus gambar lama dulu
        if ($anime->cover_image && Storage::disk('public')->exists($anime->cover_image)) {
            Storage::disk('public')->delete($anime->cover_image);
        }
        
        // Simpan gambar baru
        $validatedData['cover_image'] = $request->file('cover_image')->store('covers', 'public');
    }

    // 3. Update data di database
    $anime->update($validatedData);

    // 4. Kembali ke daftar anime
    return redirect()->route('animes.index')->with('success', 'Data anime berhasil diperbarui!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Anime $anime)
    {
        // Hapus gambar dari folder penyimpanan (storage) agar hardisk tidak penuh
    if ($anime->cover_image && Storage::disk('public')->exists($anime->cover_image)) {
        Storage::disk('public')->delete($anime->cover_image);
    }

    // Hapus data dari database
    $anime->delete();

    // Kembalikan ke halaman daftar dengan pesan sukses
    return redirect()->route('animes.index')->with('success', 'Data anime berhasil dihapus!');
    }

    public function exportPdf()
    {
        $total_users = User::count();
        // Ambil semua data anime dari database
        $animes = Anime::all();
        $total_animes = $animes->count();

        $tanggal_cetak = now()->translatedFormat('d F Y');

        // Load view khusus PDF dan kirim data anime
        $pdf = Pdf::loadView('admin.animes.pdf', compact('animes', 'total_users', 'total_animes', 'tanggal_cetak'));

        // Unduh file dengan nama Katalog_Anime.pdf
        return $pdf->download('Laporan_sistem_anime.pdf');
    }
}
