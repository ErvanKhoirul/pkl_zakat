@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4>Daftar Program</h4>
    <a href="{{ route('programs.create') }}" class="btn btn-success">+ Tambah Program</a>
  </div>
  <div class="card-body">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped align-middle">
      <thead>
        <tr>
          <th>No</th>
          <th>Gambar</th>
          <th>Nama Program</th>
          <th>Anggaran</th>
          <th>Dana Terkumpul</th>
          <th>Status</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($programs as $p)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
              @if($p->foto)
                <img src="{{ asset('storage/foto_program/' . $p->foto) }}" 
                     alt="Foto Program" width="80" class="img-thumbnail">
              @else
                <span class="text-muted">Tidak ada</span>
              @endif
            </td>
            <td>{{ $p->nama_program }}</td>
            <td>Rp {{ number_format($p->anggaran, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($p->dana_terkumpul, 0, ',', '.') }}</td>
            <td>
              <span class="badge bg-{{ $p->status == 'aktif' ? 'success' : 'secondary' }}">
                {{ ucfirst($p->status) }}
              </span>
            </td>
            <td>{{ $p->tanggal_mulai }} - {{ $p->tanggal_selesai ?? '-' }}</td>
            <td>
              <a href="{{ route('programs.show', $p->id) }}" class="btn btn-info btn-sm">Detail</a>
              <a href="{{ route('programs.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
              <form action="{{ route('programs.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center">Belum ada program</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
