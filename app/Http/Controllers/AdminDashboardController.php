<?php

namespace App\Http\Controllers;
use \App\Models\Anime;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index() {
    $totalAnime = Anime::count();
    $totalUser = User::count();

    // Mengambil data jumlah anime per genre untuk grafik
        $animePerGenre = Anime::select('genre', DB::raw('count(*) as total'))
            ->groupBy('genre')
            ->pluck('total', 'genre')
            ->toArray();

        // Memisahkan nama genre dan jumlah angkanya
        $genres = array_keys($animePerGenre);
        $totals = array_values($animePerGenre);

    return view('admin.dashboard', compact('totalAnime', 'totalUser', 'genres', 'totals'));
}
}
