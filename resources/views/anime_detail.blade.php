@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <!-- Kotak Utama Anime -->
    <div class="card bg-dark text-light border-secondary mb-4 shadow-sm">
        
        <!-- Header Judul Hitam -->
        <div class="card-header bg-black border-secondary py-2">
            <h5 class="mb-0 fw-bold" style="font-size: 1.1rem;">{{ $anime->title }} Subtitle Indonesia</h5>
        </div>
        
        <!-- Banner Abu-abu -->
        <div class="text-center py-2 fw-bold text-dark" style="background-color: #d6d6d6;">
            Streaming {{ $anime->title }} Sub Indo
        </div>

        <div class="card-body">
            <div class="row">
                <!-- Bagian Kiri: Gambar Cover (Ukurannya dikecilkan dan dipaskan) -->
                <div class="col-12 col-md-auto mb-3 text-center text-md-start">
                    <img src="{{ asset('storage/' . $anime->cover_image) }}" alt="{{ $anime->title }}" class="img-fluid border border-secondary" style="width: 220px; height: 310px; object-fit: cover;">
                </div>

                <!-- Bagian Kanan: Detail Informasi (Mengambil sisa ruang yang ada) -->
                <div class="col-12 col-md">
                    <!-- Menggunakan tabel agar titik dua (:) sejajar rapi -->
                    <table class="table table-dark table-borderless table-sm text-light mb-0" style="font-size: 0.95rem;">
                        <tbody>
                            <tr>
                                <td style="width: 120px; color: #a9a9a9;">Judul</td>
                                <td style="width: 10px;">:</td>
                                <td>{{ $anime->title }}</td>
                            </tr>
                            <tr>
                                <td style="color: #a9a9a9;">Japanese</td>
                                <td>:</td>
                                <td>-</td> 
                            </tr>
                            <tr>
                                <td style="color: #a9a9a9;">Skor</td>
                                <td>:</td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td style="color: #a9a9a9;">Produser</td>
                                <td>:</td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td style="color: #a9a9a9;">Tipe</td>
                                <td>:</td>
                                <td>TV</td>
                            </tr>
                            <tr>
                                <td style="color: #a9a9a9;">Status</td>
                                <td>:</td>
                                <td>Completed</td>
                            </tr>
                            <tr>
                                <td style="color: #a9a9a9;">Total Episode</td>
                                <td>:</td>
                                <td>{{ $anime->episodes->count() }}</td> 
                            </tr>
                            <tr>
                                <td style="color: #a9a9a9;">Durasi</td>
                                <td>:</td>
                                <td>24 Menit</td>
                            </tr>
                            <tr>
                                <td style="color: #a9a9a9;">Studio</td>
                                <td>:</td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td style="color: #a9a9a9;">Genre</td>
                                <td>:</td>
                                <td>{{ $anime->genre }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Bagian Bawah: Sinopsis (Lebar Penuh) -->
            <div class="mt-3 pt-3 border-top border-secondary" style="color: #d1d1d1;">
                <p style="white-space: pre-line; text-align: justify; line-height: 1.7; font-size: 0.95rem;">{{ $anime->synopsis }}</p>
            </div>
        </div>
    </div>

    <!-- Kotak Daftar Episode -->
    <div class="card bg-dark text-light border-secondary shadow-sm">
        <div class="card-header bg-black border-secondary py-2">
            <h5 class="mb-0 fw-bold" style="font-size: 1.1rem;">Daftar Episode</h5>
        </div>
        <div class="card-body p-0">
            @if($anime->episodes->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($anime->episodes->sortBy('episode_number') as $episode)
                        <a href="{{ $episode->watch_link }}" target="_blank" class="list-group-item list-group-item-action bg-dark text-light d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #444;">
                            <div style="font-size: 0.95rem;">
                                <span class="fw-bold text-info">Episode {{ $episode->episode_number }}</span>
                                <span class="mx-2 text-secondary">|</span>
                                <span>{{ $episode->title }}</span>
                            </div>
                            <span class="badge bg-primary rounded px-3 py-2"><i class="bi bi-play-fill"></i> Tonton</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="p-3 text-warning">
                    Belum ada episode yang tersedia.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection