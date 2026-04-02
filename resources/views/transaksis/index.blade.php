@extends('layouts.dashboard')

@section('content')
<div class="card mb-3">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Ringkasan Zakat</span>
    <form action="{{ route('transaksis.index') }}" method="GET" class="d-flex align-items-center">
      <label for="tahun" class="me-2">Pilih Tahun:</label>
      <select name="tahun" id="tahun" class="form-select me-2" onchange="this.form.submit()">
        @foreach ($tahunTersedia as $tahun)
          <option value="{{ $tahun }}" {{ $tahunDipilih == $tahun ? 'selected' : '' }}>
            {{ $tahun }}
          </option>
        @endforeach
      </select>
    </form>
  </div>
  <div class="card-body">
    <p><strong>Total Zakat Tahun {{ $tahunDipilih }}:</strong> Rp {{ number_format($totalTahunDipilih, 0, ',', '.') }}</p>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Daftar Transaksi Zakat Tahun {{ $tahunDipilih }}</span>
    <a href="{{ route('transaksis.create') }}" class="btn btn-primary btn-sm">+ Tambah Transaksi</a>
  </div>
  <div class="card-body">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Donor</th>
          <th>Jenis Zakat</th>
          <th>Jumlah</th>
          <th>Tanggal</th>
          <th>Metode Pembayaran</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($transaksis as $index => $transaksi)
          <tr>
            <td>{{ $index + $transaksis->firstItem() }}</td>
            <td>{{ $transaksi->donor->nama ?? '-' }}</td>
            <td>{{ $transaksi->jenisZakat->jenis_zakat ?? '-' }}</td>
            <td>Rp {{ number_format($transaksi->amount, 0, ',', '.') }}</td>
            <td>{{ \Carbon\Carbon::parse($transaksi->date)->format('d-m-Y') }}</td>
            <td>{{ ucfirst($transaksi->payment_method) }}</td>
            <td>{{ ucfirst($transaksi->status) }}</td>
            <td>
              <a href="{{ route('transaksis.show', $transaksi->id) }}" class="btn btn-info btn-sm">Detail</a>
              <a href="{{ route('transaksis.edit', $transaksi->id) }}" class="btn btn-warning btn-sm">Edit</a>
              <form action="{{ route('transaksis.destroy', $transaksi->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center">Belum ada transaksi zakat di tahun {{ $tahunDipilih }}</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    {{-- Pagination --}}
    {{ $transaksis->links() }}
  </div>
</div>
@endsection
