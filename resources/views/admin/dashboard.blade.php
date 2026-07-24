@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Dashboard Admin</h2>
                <!-- Tombol Export sesuai syarat ujian -->
                <div>

                    <!-- Tombol Tambah Data -->
                    <a href="{{ route('animes.create') }}" class="btn btn-primary me-2">+ Tambah Anime</a>
                    <a href="{{ route('animes.index') }}" class="btn btn-info text-white">Daftar Anime</a>

                    <a href="{{ route('admin.animes.export_pdf') }}" class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf"></i> Export PDF
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Kartu Statistik -->
                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Anime</h5>
                            <p class="card-text display-4">{{ $totalAnime }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-secondary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total User</h5>
                            <p class="card-text display-4">{{ $totalUser }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection
