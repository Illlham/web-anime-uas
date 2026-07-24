@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">Tambah Data Anime</div>

                <div class="card-body">
                    <form action="{{ route('animes.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Judul Anime</label>
                            <input type="text" name="title" class="form-control" placeholder="Contoh: Bocchi the Rock!" required>
                        </div>
                            <div class="mb-3">
                            <label class="form-label">Genre</label>
                            <input type="text" name="genre" class="form-control" placeholder="Contoh: Slice of Life, School" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sinopsis</label>
                            <textarea name="synopsis" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto Sampul (Maks 2MB)</label>
                            <input type="file" name="cover_image" class="form-control" accept="image/*" required>
                        </div>

                        <button type="submit" class="btn btn-success">Simpan Data</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection