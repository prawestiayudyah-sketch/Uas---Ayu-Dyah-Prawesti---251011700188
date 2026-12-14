<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Lapangan Olahraga</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #0d6efd; color: white; }
    </style>
</head>
<body>
    <h2>Laporan Data Lapangan Olahraga</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lapangan</th>
                <th>Jenis</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lapangans as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_lapangan }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->kondisi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>