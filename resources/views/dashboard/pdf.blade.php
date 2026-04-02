<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Jenis Zakat - {{ $bulan }}</title>

    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
            font-size: 12px;
        }
        h2, h4 {
            text-align: center;
            margin-bottom: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background: #f0f0f0;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 12px;
        }
        .section-title {
            margin-top: 25px;
            font-weight: bold;
            border-bottom: 1px solid #333;
            padding-bottom: 4px;
        }
    </style>

</head>
<body>

    <h2>LAPORAN JENIS ZAKAT</h2>
    <h4>Bulan: {{ $bulan }}</h4>
    <hr>

    {{-- Statistik --}}
    <h4 class="section-title">Statistik Data</h4>
    <table>
        <tr>
            <th>Total Jenis Zakat</th>
            <th>Total Muzakki</th>
            <th>Total Mustahik</th>
            <th>Total Distribusi</th>
        </tr>
        <tr>
            <td>{{ $totalJenisZakat }}</td>
            <td>{{ $totalMuzzaki }}</td>
            <td>{{ $totalMustahik }}</td>
            <td>Rp {{ number_format($totalDistribusi, 0, ',', '.') }}</td>
        </tr>
    </table>

    {{-- Jenis Zakat --}}
    <h4 class="section-title">Daftar Jenis Zakat</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis Zakat</th>
                <th>Deskripsi</th>
                <th>Tanggal Ditambahkan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jenisZakatList as $i => $zakat)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $zakat->jenis_zakat }}</td>
                    <td>{{ $zakat->description ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($zakat->created_at)->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">Tidak ada data jenis zakat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Transaksi Terbaru --}}
    <h4 class="section-title">Transaksi Zakat Terakhir</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Muzzaki</th>
                <th>Jenis Zakat</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($latestTransaksis as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $t->donor->name ?? '-' }}</td>
                    <td>{{ $t->jenisZakat->jenis_zakat ?? '-' }}</td>
                    <td>Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Tidak ada transaksi terbaru.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Mustahik --}}
    <h4 class="section-title">Mustahik Belum Menerima Zakat</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mustahik</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mustahikBelumDibantu as $i => $m)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $m->name }}</td>
                    <td>{{ $m->category }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align:center;">Semua mustahik sudah menerima zakat bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </div>

</body>
</html>
