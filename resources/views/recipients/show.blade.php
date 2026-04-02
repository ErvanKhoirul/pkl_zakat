@extends('layouts.dashboard')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Detail Mustahik</h4>
    </div>

    <div class="card-body">

        <div class="mb-2">
            <strong>No Induk:</strong> {{ $recipient->no_induk }}
        </div>

        <div class="mb-2">
            <strong>Nama:</strong> {{ $recipient->name }}
        </div>

        <div class="mb-2">
            <strong>Kategori:</strong> {{ $recipient->category }}
        </div>

        <div class="mb-2">
            <strong>Pendidikan:</strong> {{ $recipient->education_level }}
        </div>

        <a href="{{ route('recipients.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </div>
</div>
@endsection
