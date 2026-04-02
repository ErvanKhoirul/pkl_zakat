@extends('layouts.user')

@section('content')
<div class="container py-4">
  <h1 class="h3 mb-4">Daftar Wakaf Aset</h1>

  {{-- Filter --}}
  <form method="GET" action="{{ route('wakaf.index') }}" class="mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-md-3">
        <label for="asset_type" class="form-label">Jenis Aset</label>
        <input type="text" name="asset_type" id="asset_type" value="{{ request('asset_type') }}" class="form-control" placeholder="Contoh: Tanah, Bangunan">
      </div>

      <div class="col-md-3">
        <label for="location" class="form-label">Lokasi</label>
        <input type="text" name="location" id="location" value="{{ request('location') }}" class="form-control" placeholder="Contoh: Jakarta">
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
        <a href="{{ route('wakaf.index') }}" class="btn btn-secondary">
          <i class="bi bi-arrow-clockwise"></i> Reset
        </a>
      </div>
    </div>
  </form>

  {{-- Tabel --}}
  @if($wakaf_assets->count())
  <div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Jenis Aset</th>
          <th>Nilai Aset</th>
          <th>Lokasi</th>
          <th>Keterangan</th>
          <th>Dibuat</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($wakaf_assets as $index => $asset)
        <tr>
          <td>{{ $loop->iteration + ($wakaf_assets->currentPage() - 1) * $wakaf_assets->perPage() }}</td>
          <td>{{ $asset->asset_type }}</td>
          <td>Rp {{ number_format($asset->value, 0, ',', '.') }}</td>
          <td>{{ $asset->location }}</td>
          <td>{{ Str::limit($asset->description, 50) }}</td>
          <td>{{ $asset->created_at->format('d M Y') }}</td>
          <td>
            <a href="{{ route('wakaf.show', $asset->id) }}" class="btn btn-sm btn-primary">
              Detail
            </a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-3 d-flex justify-content-center">
    {{ $wakaf_assets->appends(request()->query())->links() }}
  </div>
  @else
    <div class="alert alert-info">
      Belum ada data wakaf aset.
    </div>
  @endif
</div>
@endsection
