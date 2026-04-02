<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Agregat</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 14px;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            margin-top: 20px;
        }
        td {
            padding: 8px;
        }
    </style>
</head>
<body>
    <h2>Laporan Agregat</h2>
    <p><strong>Tanggal Dicetak:</strong> {{ $date }}</p>

    <table>
        <tr>
            <td><strong>Total Kendaraan Masuk (belum keluar)</strong></td>
            <td>: {{ $kendaraanMasukCount }}</td>
        </tr>
        <tr>
            <td><strong>Total Kendaraan Keluar</strong></td>
            <td>: {{ $kendaraanKeluarCount }}</td>
        </tr>
        <tr>
            <td><strong>Total Pembayaran</strong></td>
            <td>: Rp{{ number_format($pembayaranTotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Total Keuangan</strong></td>
            <td>: Rp{{ number_format($keuanganTotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Terakhir Kendaraan Masuk</strong></td>
            <td>: {{ $latestKendaraanMasukDate ? \Carbon\Carbon::parse($latestKendaraanMasukDate)->format('d/m/Y H:i') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Terakhir Kendaraan Keluar</strong></td>
            <td>: {{ $latestKendaraanKeluarDate ? \Carbon\Carbon::parse($latestKendaraanKeluarDate)->format('d/m/Y H:i') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Terakhir Pembayaran</strong></td>
            <td>: {{ $latestPembayaranDate ? \Carbon\Carbon::parse($latestPembayaranDate)->format('d/m/Y H:i') : '-' }}</td>
        </tr>
        <tr>
            <td><strong>Terakhir Keuangan</strong></td>
            <td>: {{ $latestKeuanganDate ? \Carbon\Carbon::parse($latestKeuanganDate)->format('d/m/Y H:i') : '-' }}</td>
        </tr>
    </table>
</body>
</html>