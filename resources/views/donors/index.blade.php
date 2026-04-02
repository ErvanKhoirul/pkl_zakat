@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5>Daftar Donor</h5>
    <a href="{{ route('donors.create') }}" class="btn btn-primary btn-sm">+ Tambah Donor</a>
  </div>

  <div class="card-body">

    {{-- Alert sukses --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Filter --}}
    <form method="GET" action="{{ route('donors.index') }}" class="mb-4">
      <div class="row g-3 align-items-end">
        
        <div class="col-md-3">
          <label for="name" class="form-label">Nama Donor</label>
          <input type="text" name="nama" id="name" value="{{ request('name') }}" class="form-control" placeholder="Cari nama donor...">
        </div>

        <div class="col-md-3">
          <label for="nama_keluarga" class="form-label">Nama Keluarga</label>
          <input type="text" name="nama_keluarga" id="nama_keluarga" value="{{ request('nama_keluarga') }}" class="form-control" placeholder="Cari nama keluarga...">
        </div>

        <div class="col-md-3">
          <label for="address" class="form-label">Alamat</label>
          <input type="text" name="address" id="address" value="{{ request('address') }}" class="form-control" placeholder="Cari alamat...">
        </div>

        <div class="col-md-3">
          <label for="sosmed" class="form-label">Sosial Media</label>
          <input type="text" name="sosmed" id="sosmed" value="{{ request('sosmed') }}" class="form-control" placeholder="Cari akun sosmed...">
        </div>

        <div class="col-md-3">
          <label for="tipe_donatur" class="form-label">Tipe Donatur</label>
          <input type="text" name="tipe_donatur" id="tipe_donatur" value="{{ request('tipe_donatur') }}" class="form-control" placeholder="Cari tipe donatur...">
        </div>

        <div class="col-md-3">
          <label for="donatur" class="form-label">Donatur</label>
          <input type="text" name="donatur" id="donatur" value="{{ request('donatur') }}" class="form-control" placeholder="Cari donatur...">
        </div>

        <div class="col-md-12 text-end mt-3">
          <button type="submit" class="btn btn-primary me-2">
            <i class="bi bi-funnel"></i> Filter
          </button>
          <a href="{{ route('donors.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-clockwise"></i> Reset
          </a>
        </div>

      </div>
    </form>

    {{-- Tabel Donor --}}
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Nama Keluarga</th>
          <th>Alamat</th>
          <th>No. Telepon</th>
          <th>Sosmed</th>
          <th>Tipe Donatur</th>
          <th>Donatur</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($donors as $index => $donor)
          <tr>
            <td>{{ $index + $donors->firstItem() }}</td>
            <td>{{ $donor->nama }}</td>
            <td>{{ $donor->nama_keluarga }}</td>
            <td>{{ $donor->alamat }}</td>
            <td>{{ $donor->no_telepon }}</td>
            <td>{{ $donor->sosial_media }}</td>
            <td>{{ $donor->tipe_donatur }}</td>
            <td>{{ $donor->donatur }}</td>

            <td>
              <a href="{{ route('donors.edit', $donor->id) }}" class="btn btn-warning btn-sm">Edit</a>

              <form action="{{ route('donors.destroy', $donor->id) }}" method="POST" class="d-inline" 
                    onsubmit="return confirm('Yakin ingin menghapus donor ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9" class="text-center">Belum ada data donor</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-3">
      {{ $donors->appends(request()->query())->links() }}
    </div>

  </div>
</div>
@endsection
