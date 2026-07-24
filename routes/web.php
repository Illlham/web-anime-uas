<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AnimeController;
use App\Http\Controllers\EpisodeController;
use App\Http\Controllers\AdminDashboardController;

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes(['verify' => true]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// Rute untuk user melihat detail dan daftar episode anime
Route::get('/anime/{id}', [App\Http\Controllers\HomeController::class, 'show'])->name('anime.show')->middleware('auth');

// Rute khusus Admin
Route::middleware(['auth', 'verified', 'is_admin'])->group(function () {
    // Route::get('/admin/dashboard', function () {
    //     return view('admin.dashboard');
    // })->name('admin.dashboard');

    Route::get('/admin/animes/export-pdf', [AnimeController::class, 'exportPdf'])->name('admin.animes.export_pdf');
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('/admin/animes', AnimeController::class);
    Route::post('/admin/animes/{anime}/episodes', [EpisodeController::class, 'store'])->name('episodes.store');

    
    Route::delete('/admin/episodes/{episode}', [EpisodeController::class, 'destroy'])->name('episodes.destroy');
});

// REST API Endpoint untuk mengambil data anime
Route::get('/api/animes', function () {
    $animes = \App\Models\Anime::all();
    
    return response()->json([
        'success' => true,
        'message' => 'Berhasil mengambil data katalog anime',
        'data'    => $animes
    ], 200);
});