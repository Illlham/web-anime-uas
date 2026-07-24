<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth','verified']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
       
        // Lakukan pencarian jika ada kata kunci, jika tidak tampilkan semua
        $animes = Anime::when($search, function ($query, $search) {
            return $query->where('title', 'like', '%' . $search . '%');
        })
        ->latest()
        ->paginate(12)
        ->withQueryString(); // Memastikan pagination tidak rusak saat melakukan pencarian

        return view('home', compact('animes'));
    }

    public function show($id)
    {
        // Cari anime berdasarkan ID, sekaligus ambil data relasi episodenya
        $anime = Anime::with('episodes')->findOrFail($id);

        // Kirim datanya ke halaman detail (halaman ini akan kita buat nanti)
        return view('anime_detail', compact('anime'));
    }
}
