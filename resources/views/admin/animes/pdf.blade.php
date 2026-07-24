<!DOCTYPE html>
<html>
<head>
    <title>Laporan Sistem Anime</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 20px; }
        .summary-box { 
            border: 1px solid #333; 
            padding: 15px; 
            margin-bottom: 20px; 
            background-color: #f8f9fa;
        }
        .summary-box p { margin: 5px 0; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #2c3e50; color: white; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Perkembangan Sistem Anime</h2>
        <p>Tanggal Cetak: {{ $tanggal_cetak }}</p>
    </div>
    
    <div class="summary-box">
        <p>Total Pengguna (User): {{ $total_users }} Orang</p>
        <p>Total Koleksi Anime: {{ $total_animes }} Judul</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Anime</th>
                <th>Genre</th>
                <th>Total Episode</th>
            </tr>
        </thead>
        <tbody>
            @foreach($animes as $index => $anime)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $anime->title }}</td>
                <td>{{ $anime->genre }}</td>
                <td>{{ $anime->episodes->count() }} Episode</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>