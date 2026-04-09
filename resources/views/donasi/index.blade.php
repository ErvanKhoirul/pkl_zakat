@extends('layouts.user')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Card Utama --}}
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">

                    {{-- Judul --}}
                    <h3 class="fw-bold text-primary mb-2 text-center">
                        💖 Mari Berdonasi
                    </h3>

                    <p class="text-muted text-center mb-4">
                        Setiap kebaikan yang Anda berikan sangat berarti bagi mereka yang membutuhkan.
                    </p>

                    <hr>

                    {{-- Pilihan Donasi --}}
                    <h5 class="fw-bold text-secondary mb-3">Pilih Metode Donasi</h5>

                    {{-- Opsi: Donasi Lewat Website --}}
                    <a href="{{ route('donasi.userForm', $id) }}"
                       class="btn btn-primary w-100 py-3 mb-3 rounded-3 d-flex justify-content-center align-items-center gap-2">
                        <i class="bi bi-credit-card fs-4"></i> 
                        <span class="fw-semibold">Donasi Langsung Lewat Website</span>
                    </a>

                    {{-- Opsi: Donasi via WhatsApp --}}
                    <a href="https://wa.me/6283865233887?text=Halo%20Admin,%20saya%20ingin%20berdonasi"
                       target="_blank"
                       class="btn btn-success w-100 py-3 rounded-3 d-flex justify-content-center align-items-center gap-2">
                        <i class="bi bi-whatsapp fs-4"></i>
                        <span class="fw-semibold">Donasi via WhatsApp</span>
                    </a>

                    <hr class="my-4">

                    {{-- Info Rekening --}}
                    <div class="bg-light p-3 rounded-4 border text-center">
                        <p class="fw-semibold mb-1 text-primary">Nomor Rekening Yayasan</p>
                        <p class="mb-0 fs-5">
                            Bank BSI <br>
                            <strong class="text-dark">1234 5678 9012</strong> <br>
                            a.n. Yayasan Amal Sejahtera
                        </p>
                    </div>

                  {{-- QRIS --}}
             {{-- 
              <div class="text-center mt-4 mb-3">
              <p class="fw-semibold mb-2">Atau Scan QRIS:</p>

            <img src="{{ asset('img/qris.png') }}"
             alt="QRIS"
             class="img-fluid rounded-3 shadow"
            style="max-width: 230px;">
            </div>
           jika mau berfungsi hapus tutup karawal yang di bawah QRIS --}} 


                </div>
            </div>

        </div>
    </div>
</div>
@endsection
