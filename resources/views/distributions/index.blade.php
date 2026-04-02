@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h4 class="mb-0">Daftar Distribusi</h4>
    <a href="{{ route('distributions.create') }}" class="btn btn-primary btn-sm">+ Tambah Distribusi</a>
  </div>
  <div class="card-body">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>No</th>
          <th>Penerima</th>
          <th>Program</th>
          <th>Jenis Zakat</th>
          <th>Jumlah</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($distributions as $distribution)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $distribution->recipient->name }}</td>
            <td>{{ $distribution->program->nama_program ?? '-' }}</td>
            <td>{{ $distribution->jenisZakat->jenis_zakat }}</td>
           <td>Rp {{ number_format($distribution->amount, 0, ',', '.') }}</td>
            <td>{{ $distribution->date }}</td>
            <td>
              <a href="{{ route('distributions.show', $distribution->id) }}" class="btn btn-info btn-sm">Detail</a>
              <a href="{{ route('distributions.edit', $distribution->id) }}" class="btn btn-warning btn-sm">Edit</a>
              <form action="{{ route('distributions.destroy', $distribution->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center">Belum ada distribusi</td></tr>
        @endforelse
      </tbody>
    </table>

    <div class="mt-3">
      {{ $distributions->links() }}
    </div>
  </div>
</div>
@endsection
