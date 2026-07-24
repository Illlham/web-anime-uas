@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col-md-12">
            <h2>Kelola Episode: {{ $anime->title }}</h2>
            <a href="{{ route('animes.index') }}" class="btn btn-secondary">Kembali ke Daftar Anime</a>
        </div>
    </div>

    <div class="row">
        <!-- Bagian Kiri: Daftar Episode -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">Daftar Episode</div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Eps</th>
                                <th>Judul Episode</th>
                                <th>Link Video</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($episodes as $episode)
                                <tr>
                                    <td>{{ $episode->episode_number }}</td>
                                    <td>{{ $episode->title }}</td>
                                    <td><a href="{{ $episode->watch_link }}" target="_blank">Lihat Video</a></td>
                                    <td>
                                        <form id="delete-episode-{{ $episode->id }}" action="{{ route('episodes.destroy', $episode->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDeleteEpisode({{ $episode->id }})">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada episode untuk anime ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Bagian Kanan: Form Tambah Episode -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">Tambah Episode Baru</div>
                <div class="card-body">
                    <form action="{{ route('episodes.store', $anime->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Episode Ke-</label>
                            <input type="number" name="episode_number" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Judul Episode</label>
                            <input type="text" name="title" class="form-control" placeholder="Contoh: Pertemuan Pertama" required>
                        </div>
                        <div class="mb-3">
                            <label>URL / Link Video</label>
                            <input type="url" name="watch_link" class="form-control" placeholder="https://..." required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Simpan Episode</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Notifikasi Sukses -->
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: "{{ session('success') }}", 
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

<!-- Konfirmasi Hapus Episode -->
<script>
    function confirmDeleteEpisode(id) {
        Swal.fire({
            title: 'Hapus Episode?',
            text: "Data episode ini akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-episode-' + id).submit();
            }
        });
    }
</script>

@endsection