@extends('layouts.user')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">

                    <h3 class="fw-bold text-primary mb-3 text-center">
                        Form Donasi
                    </h3>

                    <p class="text-muted text-center mb-4">
                        Silakan isi form berikut untuk melakukan donasi.
                    </p>

                    {{-- Alert sukses --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- FORM --}}
                    <form action="{{ route('donasi.userStore') }}" method="POST">
                        @csrf
                        
                        <input type="hidden" name="program_id" value="{{ $program->id }}">
                        
                        {{-- Nama --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama</label>
                            <input type="text" name="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama') }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nominal --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nominal Donasi (Rp)</label>
                            <input type="number" name="nominal"
                                   class="form-control @error('nominal') is-invalid @enderror"
                                   value="{{ old('nominal') }}" min="1000" required>
                            @error('nominal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Pesan --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pesan (opsional)</label>
                            <textarea name="pesan" class="form-control">{{ old('pesan') }}</textarea>
                        </div>

                        {{-- Submit --}}
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            Kirim Donasi
                        </button>

                        <a href="{{ url()->previous() }}" class="btn btn-light w-100 mt-3">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
