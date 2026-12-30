<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Reservasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-white text-gray-800 p-6">
    <div class="no-print mb-4">
        <button onclick="window.print()" class="bg-primary text-white px-4 py-2 rounded">Cetak</button>
    </div>
    <h1 class="text-xl font-bold mb-4">Laporan Kunjungan dan Pendapatan</h1>
    <table class="w-full text-sm border">
        <thead>
            <tr class="bg-gray-100">
                <th class="border px-2 py-1 text-left">Kode</th>
                <th class="border px-2 py-1 text-left">Tanggal</th>
                <th class="border px-2 py-1 text-left">Unit</th>
                <th class="border px-2 py-1 text-left">Jumlah Orang</th>
                <th class="border px-2 py-1 text-right">Biaya</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservasi as $r)
                <tr>
                    <td class="border px-2 py-1">{{ $r->kode_reservasi }}</td>
                    <td class="border px-2 py-1">{{ $r->tanggal_masuk->format('d M Y') }}</td>
                    <td class="border px-2 py-1">{{ $r->detailReservasi->pluck('unit.nama_unit')->implode(', ') }}</td>
                    <td class="border px-2 py-1">{{ $r->jumlah_orang }} orang</td>
                    <td class="border px-2 py-1 text-right">Rp {{ number_format($r->total_biaya, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4 text-sm font-semibold flex justify-between">
        <span>TOTAL KUNJUNGAN: {{ $totalKunjungan }}</span>
        <span>TOTAL PENDAPATAN: Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
    </div>
    <script>
        window.addEventListener('load', function () { window.print(); });
    </script>
</body>
</html>