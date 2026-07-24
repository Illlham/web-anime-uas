@extends('layouts.app') <!-- Sesuaikan dengan layout utamamu -->

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2>Daftar Anime</h2>
        </div>
        <div class="col-md-6 text-end">
            <!-- Tombol Tambah Anime -->
            <a href="{{ route('animes.create') }}" class="btn btn-primary">+ Tambah Anime</a>
        </div>
    </div>

    <!-- Kolom Pencarian -->
    <form action="{{ route('animes.index') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari judul anime..." value="{{ request('search') }}">
            <button class="btn btn-outline-secondary" type="submit">Cari</button>
        </div>
    </form>

    <!-- Tabel Daftar Anime -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Genre</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($animes as $index => $anime)
                        <tr>
                            <td>{{ $animes->firstItem() + $index }}</td>
                            <td>
                                <!-- Menampilkan gambar, pastikan kamu sudah jalankan php artisan storage:link -->
                                <img src="{{ asset('storage/' . $anime->cover_image) }}" alt="{{ $anime->title }}" width="70">
                            </td>
                            <td>{{ $anime->title }}</td>
                            <td>{{ $anime->genre }}</td>
                            <td>
                                <!-- Tombol Edit -->
                                <a href="{{ route('animes.edit', $anime->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <!-- Tombol Kelola Episode (Mengarah ke fungsi show) -->
                                <a href="{{ route('animes.show', $anime->id) }}" class="btn btn-sm btn-info text-white">Kelola Episode</a>
                                
                                <!-- Tombol Hapus (Harus pakai Form) -->
                                <form action="{{ route('animes.destroy', $anime->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus anime ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $anime->id }})">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data anime atau anime tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
                
            <!-- Menampilkan Pagination (Tombol Next/Prev) -->
            <div class="mt-3">
                {{ $animes->links() }}
            </div>
        </div>
    </div>
</div>
<!-- 1. Pasang Library SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- 2. Script Pop-up Sukses (Perhatikan tanda kutip ganda pada text) -->
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: "{{ session('success') }}", // Menggunakan kutip ganda di luar
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

<!-- 3. Script Pop-up Konfirmasi Hapus -->
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: "Data anime dan gambarnya akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection