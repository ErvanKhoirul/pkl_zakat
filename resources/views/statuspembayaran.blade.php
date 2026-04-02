@extends('layouts.dashboard')

@section('content')
<div class="container">
    <h3 class="mb-4">Status Pembayaran</h3>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Plat</th>
                    <th>Harga</th>
                    <th>Tanggal</th>
                    <th>Status Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayarans as $index => $pembayaran)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        {{ $pembayaran->kendaraanMasuk->dataKendaraan->plat_nomor 
                            ?? ($pembayaran->kendaraanKeluar->kendaraanMasuk->dataKendaraan->plat_nomor ?? '-') }}
                    </td>
                    <td>Rp {{ number_format($pembayaran->harga, 0, ',', '.') }}</td>
                    <td>{{ $pembayaran->created_at->format('d-m-Y H:i') }}</td>
                    <td>
                        @if ($pembayaran->status_pembayaran)
                            <span class="badge bg-success">Sudah Bayar</span>
                        @else
                            <span class="badge bg-warning">Belum Bayar</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">Tidak ada data pembayaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
