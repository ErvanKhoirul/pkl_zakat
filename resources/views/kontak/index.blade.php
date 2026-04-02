@extends('layouts.user')

@section('title', 'Kontak Kami')

@section('content')
<div class="container py-4">

    {{-- Judul --}}
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary">Hubungi Kami</h2>
        <p class="text-muted">Kami siap membantu Anda dalam menyalurkan zakat, infak, dan sedekah untuk anak yatim.</p>
    </div>

    {{-- Pesan Sukses --}}
    @if (session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        {{-- Form Kontak --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold mb-3 text-primary">Kirim Pesan</h5>
                    <form action="{{ route('kontak.kirim') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="pesan" class="form-label">Pesan Anda</label>
                            <textarea name="pesan" id="pesan" rows="5" class="form-control" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Info Kontak --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3 text-primary">Informasi Kontak</h5>
                    <p><strong>Alamat:</strong><br>Jl.Sasag gantung</p>

                    {{-- Tombol WhatsApp Langsung Chat --}}
                    @php
                        $nomor_wa = '6289530352825'; // Format internasional TANPA tanda + atau 0 di depan
                        $pesan = urlencode('Halo, saya ingin bertanya tentang zakat dan donasi di Zakat Yatim.');
                        $link_wa = "https://wa.me/{$nomor_wa}?text={$pesan}";
                    @endphp

                    <p><strong>Telepon / WhatsApp:</strong><br>
                        <a href="{{ $link_wa }}" target="_blank" class="text-success fw-bold text-decoration-none">
                            <i class="bi bi-whatsapp"></i> 0895-3035-2825
                        </a>
                    </p>

                    <p><strong>Email:</strong><br>info@zakatyatim.or.id</p>

                    <hr>
                    <h6 class="fw-bold text-primary mb-3">Jam Operasional</h6>
                    <p>Senin - Jumat: 08.00 - 16.00 WIB<br>Sabtu: 08.00 - 12.00 WIB</p>

                  <hr>

        <hr>

<h6 class="fw-bold text-primary mb-3">Ikuti Kami</h6>
<div class="d-flex align-items-center gap-3 fs-4">
    <a href="#" class="text-primary">
        <i class="bi bi-facebook"></i>
    </a>
    <a href="https://www.instagram.com/ervnnsnii/" class="text-danger">
        <i class="bi bi-instagram"></i>
    </a>
    <a href="#" class="text-info">
        <i class="bi bi-twitter"></i>
    </a>
    <a href="{{ $link_wa ?? '#' }}" target="_blank" class="text-success">
        <i class="bi bi-whatsapp"></i>
    </a>
</div>


                </div>
            </div>
        </div>
    </div>

    {{-- Google Maps --}}
    <div class="mt-5">
        <h5 class="fw-bold mb-3 text-primary text-center">Lokasi Kami</h5>
      <div class="ratio ratio-16x9">
    <iframe
        src="https://www.google.com/maps?q=Jl.+Sasak+Gantung,+Kota+Bandung,+Jawa+Barat&output=embed"
        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy">
    </iframe>
</div>

    </div>
</div>
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

@endsection
