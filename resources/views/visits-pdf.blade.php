<!DOCTYPE html>
<html>
<head>
    <title>Laporan Tamu PTBA</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { bg-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN KUNJUNGAN TAMU</h2>
        <h3>PTBA KERTAPATI PORT</h3>
        <p>Tanggal Cetak: {{ date('d-m-Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Tamu</th>
                <th>Instansi</th>
                <th>Tujuan</th>
                <th>Masuk</th>
                <th>Keluar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($visits as $index => $visit)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($visit->check_in)->format('d/m/Y') }}</td>
                <td>{{ $visit->visitor->nama }}</td>
                <td>{{ $visit->instansi }}</td>
                <td>{{ $visit->tujuan }}</td>
                <td>{{ \Carbon\Carbon::parse($visit->check_in)->format('H:i') }}</td>
                <td>{{ $visit->check_out ? \Carbon\Carbon::parse($visit->check_out)->format('H:i') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>