@extends('layouts.app') <!-- Sesuaikan dengan layout utamamu -->

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Edit Anime: {{ $anime->title }}</h4>
        </div>
        <div class="card-body">
            <!-- Form Edit, perhatikan action-nya mengarah ke animes.update -->
            <form action="{{ route('animes.update', $anime->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Wajib ada untuk proses Update di Laravel -->

                <div class="mb-3">
                    <label>Judul Anime</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $anime->title) }}" required>
                </div>

                <div class="mb-3">
                    <label>Genre</label>
                    <input type="text" name="genre" class="form-control" value="{{ old('genre', $anime->genre) }}" required>
                </div>

                <div class="mb-3">
                    <label>Sinopsis</label>
                    <textarea name="synopsis" class="form-control" rows="4" required>{{ old('synopsis', $anime->synopsis) }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Gambar Cover (Biarkan kosong jika tidak ingin diganti)</label><br>
                    <!-- Tampilkan gambar lama sebagai preview -->
                    <img src="{{ asset('storage/' . $anime->cover_image) }}" width="100" class="mb-2 rounded">
                    <input type="file" name="cover_image" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('animes.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection