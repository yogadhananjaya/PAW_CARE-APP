<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Donasi Pemasukan PawCare</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1F2421; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        p { color: #5C635E; margin-top: 0; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #DDD7CD; padding: 8px; text-align: left; }
        th { background-color: #EFECE6; font-size: 11px; text-transform: uppercase; }
    </style>
</head>
<body>
    <h1>Laporan Donasi Pemasukan PawCare Shelter</h1>
    <p>Dicetak pada {{ now()->format('d M Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Donatur</th>
                <th>Metode</th>
                <th>Nominal</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $d)
                <tr>
                    <td>{{ $d->kode_donasi }}</td>
                    <td>{{ $d->nama_donatur }}</td>
                    <td>{{ $d->metode_pembayaran ?? '-' }}</td>
                    <td>Rp {{ number_format((float) $d->nominal, 0, ',', '.') }}</td>
                    <td>{{ $d->tanggal->format('d-m-Y') }}</td>
                    <td>{{ $d->status_konfirmasi }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data pemasukan donasi.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
