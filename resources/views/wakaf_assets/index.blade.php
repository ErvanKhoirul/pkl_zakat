@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="mb-0">Daftar Aset Wakaf</h4>
    <a href="{{ route('wakaf_assets.create') }}" class="btn btn-primary btn-sm">
      <i class="bi bi-plus-lg"></i> Tambah Aset
    </a>
  </div>

  <div class="card-body">

    {{-- Alert --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Filter --}}
    <form method="GET" action="{{ route('wakaf_assets.index') }}" class="mb-4">
      <div class="row g-3 align-items-end">
        <div class="col-md-3">
          <label for="asset_type" class="form-label">Jenis Aset</label>
          <input type="text" name="asset_type" id="asset_type" value="{{ request('asset_type') }}" class="form-control" placeholder="Contoh: Tanah, Bangunan">
        </div>

        <div class="col-md-3">
          <label for="location" class="form-label">Lokasi</label>
          <input type="text" name="location" id="location" value="{{ request('location') }}" class="form-control" placeholder="Contoh: Bandung">
        </div>

        <div class="col-md-3">
          <label for="date_from" class="form-label">Dari Tanggal</label>
          <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="form-control">
        </div>

        <div class="col-md-3">
          <label for="date_to" class="form-label">Sampai Tanggal</label>
          <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="form-control">
        </div>

        <div class="col-md-12 text-end mt-3">
          <button type="submit" class="btn btn-primary me-2">
            <i class="bi bi-funnel"></i> Filter
          </button>
          <a href="{{ route('wakaf_assets.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-clockwise"></i> Reset
          </a>
        </div>
      </div>
    </form>

    {{-- Table --}}
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Nama Aset</th>
          <th>Jenis Aset</th>
          <th>Nilai</th>
          <th>Lokasi</th>
          <th>Donasi Masuk</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($wakafAssets as $asset)
          <tr>
            <td>{{ $loop->iteration + ($wakafAssets->currentPage() - 1) * $wakafAssets->perPage() }}</td>
            <td>{{ $asset->nama_aset }}</td>
            <td>{{ $asset->asset_type }}</td>
            <td>Rp {{ number_format($asset->value, 2, ',', '.') }}</td>
            <td>{{ $asset->location }}</td>
            <td>
              @if($asset->transaksi)
                {{ $asset->transaksi->muzakki->nama ?? 'Tanpa Nama' }} <br>
                Rp {{ number_format($asset->transaksi->amount, 0, ',', '.') }}
              @else
                -
              @endif
            </td>
            <td>
              <a href="{{ route('wakaf_assets.show', $asset->id) }}" class="btn btn-info btn-sm">Detail</a>
              <a href="{{ route('wakaf_assets.edit', $asset->id) }}" class="btn btn-warning btn-sm">Edit</a>
              <form action="{{ route('wakaf_assets.destroy', $asset->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus aset ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center">Belum ada aset wakaf</td></tr>
        @endforelse
      </tbody>
    </table>

    {{-- Pagination --}}
    <div class="mt-3 d-flex justify-content-center">
      {{ $wakafAssets->appends(request()->query())->links() }}
    </div>

  </div>
</div>
@endsection
