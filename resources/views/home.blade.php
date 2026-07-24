@extends('layouts.app')

@section('content')
<!-- Container utama pembungkus seluruh isi halaman -->
<div class="container mt-4">
    
    <!-- ========================================== -->
    <!-- BLOK 1: JUDUL DAN PENCARIAN                -->
    <!-- mb-5 memberikan gap/jarak lega ke bawah    -->
    <!-- ========================================== -->
    <div class="row mb-5 align-items-center">
        <div class="col-md-6 mb-3 mb-md-0">
            <h2 class="fw-bold text-light">Katalog Anime</h2>
            <p style="color: #94a3b8;">Pilih dan tonton anime favoritmu sekarang!</p>
        </div>
        <div class="col-md-6">
            <form action="{{ route('home') }}" method="GET">
                <div class="input-group shadow-sm">
                    <input type="text" name="search" class="form-control bg-dark border-secondary text-light" placeholder="Cari judul anime..." value="{{ request('search') }}">
                    <button class="btn btn-primary px-4" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('home') }}" class="btn btn-outline-danger px-3">Batal</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- BLOK 2: DAFTAR KARTU ANIME                 -->
    <!-- g-4 memberikan jarak antar-kartu yang rapi -->
    <!-- ========================================== -->
    <div class="row g-4">
        @forelse($animes as $anime)
            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                <div class="card h-100 shadow-sm card-navy border-0">
                    <a href="{{ route('anime.show', $anime->id) }}">
                        <img src="{{ asset('storage/' . $anime->cover_image) }}" class="card-img-top rounded-top" alt="{{ $anime->title }}" style="height: 250px; object-fit: cover;">
                    </a>
                    
                    <div class="card-body px-2 py-2 d-flex flex-column">
                        <h6 class="card-title fw-bold text-truncate mb-1" title="{{ $anime->title }}">
                            <a href="{{ route('anime.show', $anime->id) }}" class="text-decoration-none text-light">
                                {{ $anime->title }}
                            </a>
                        </h6>
                        <p class="card-text mb-0" style="font-size: 0.8rem; color: #94a3b8;">{{ $anime->genre }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center mt-5">
                <h4 class="text-muted">Anime tidak ditemukan.</h4>
            </div>
        @endforelse
    </div>
    
    <!-- Tombol Pagination -->
    <div class="d-flex justify-content-center mt-5">
        {{ $animes->links() }}
    </div>
</div>
@endsection