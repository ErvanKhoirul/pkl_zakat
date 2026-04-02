@extends('layouts.dashboard')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="d-flex justify-content-between align-items-center">
            Daftar Mustahik
            <a href="{{ route('recipients.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
        </h4>
    </div>

    <div class="card-body">

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Filter --}}
        <form method="GET" class="row g-2 mb-4">

            <div class="col-md-3">
                <input type="text" name="no_induk" class="form-control"
                       placeholder="No Induk..." value="{{ request('no_induk') }}">
            </div>

            <div class="col-md-3">
                <input type="text" name="name" class="form-control"
                       placeholder="Cari nama..." value="{{ request('name') }}">
            </div>

            <div class="col-md-3">
                <input type="text" name="category" class="form-control"
                       placeholder="Kategori..." value="{{ request('category') }}">
            </div>

            <div class="col-md-3">
                <input type="text" name="education_level" class="form-control"
                       placeholder="Pendidikan..." value="{{ request('education_level') }}">
            </div>

            <div class="col-md-2 mt-2">
                <button class="btn btn-success w-100">Filter</button>
            </div>
        </form>

        {{-- Table --}}
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th width="70">No</th>
                    <th>No Induk</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Pendidikan</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recipients as $index => $r)
                <tr>
                    {{-- Nomor berlanjut otomatis --}}
                    <td>{{ $recipients->firstItem() + $index }}</td>

                    <td>{{ $r->no_induk ?? '-' }}</td>
                    <td>{{ $r->name }}</td>
                    <td>{{ $r->category }}</td>
                    <td>{{ $r->education_level ?? '-' }}</td>

                    <td>
                        <a href="{{ route('recipients.show', $r->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('recipients.edit', $r->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('recipients.destroy', $r->id) }}"
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus data?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-3">Belum ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3  small-pagination">
            {{ $recipients->links() }}
        </div>

    </div>
</div>
@endsection
