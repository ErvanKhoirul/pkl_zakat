@extends('layouts.user')

@section('content')
<style>
    .payment-option input,
    .bank-option input,
    .ewallet-option input {
        display: none;
    }

    .payment-card,
    .bank-card,
    .ewallet-card {
        border: 2px solid #e9ecef;
        border-radius: 1rem;
        padding: 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #fff;
        height: 100%;
    }

    .payment-card:hover,
    .bank-card:hover,
    .ewallet-card:hover {
        border-color: #86b7fe;
        box-shadow: 0 0.5rem 1rem rgba(13, 110, 253, 0.08);
    }

    .payment-option input:checked + .payment-card,
    .bank-option input:checked + .bank-card,
    .ewallet-option input:checked + .ewallet-card {
        border-color: #0d6efd;
        background: #f4f8ff;
        box-shadow: 0 0.5rem 1rem rgba(13, 110, 253, 0.12);
    }

    .bank-logo,
    .ewallet-logo {
        height: 34px;
        width: auto;
        max-width: 100%;
        object-fit: contain;
    }

    .bank-section,
    .ewallet-section {
        display: none;
    }

    .bank-section.is-visible,
    .ewallet-section.is-visible {
        display: block;
    }
</style>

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

                        {{-- Metode Pembayaran --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Metode Pembayaran</label>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="payment-option d-block">
                                        <input type="radio" name="payment_method" value="cash"
                                               {{ old('payment_method') == 'cash' ? 'checked' : '' }} required>
                                        <div class="payment-card text-center">
                                            <div class="fw-bold text-dark">Tunai</div>
                                            <small class="text-muted">Bayar langsung di lokasi</small>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="payment-option d-block">
                                        <input type="radio" name="payment_method" value="transfer"
                                               {{ old('payment_method') == 'transfer' ? 'checked' : '' }} required>
                                        <div class="payment-card text-center">
                                            <div class="fw-bold text-dark">Transfer Bank</div>
                                            <small class="text-muted">Pilih bank tujuan transfer</small>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="payment-option d-block">
                                        <input type="radio" name="payment_method" value="online"
                                               {{ old('payment_method') == 'online' ? 'checked' : '' }} required>
                                        <div class="payment-card text-center">
                                            <div class="fw-bold text-dark">Online</div>
                                            <small class="text-muted">Pembayaran digital</small>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            @error('payment_method')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Pilihan Bank --}}
                        <div class="mb-3 bank-section {{ old('payment_method') == 'transfer' ? 'is-visible' : '' }}" id="bankSection">
                            <label class="form-label fw-semibold">Pilih Bank Transfer</label>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="bank-option d-block">
                                        <input type="radio" name="bank_name" value="mandiri"
                                               {{ old('bank_name') == 'mandiri' ? 'checked' : '' }}>
                                        <div class="bank-card text-center">
                                            <img src="{{ asset('assets/img/payments/mandiri.svg') }}" alt="Logo Bank Mandiri" class="bank-logo mb-3">
                                            <div class="fw-semibold">Bank Mandiri</div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="bank-option d-block">
                                        <input type="radio" name="bank_name" value="bca"
                                               {{ old('bank_name') == 'bca' ? 'checked' : '' }}>
                                        <div class="bank-card text-center">
                                            <img src="{{ asset('assets/img/payments/bca.svg') }}" alt="Logo BCA" class="bank-logo mb-3">
                                            <div class="fw-semibold">Bank BCA</div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="bank-option d-block">
                                        <input type="radio" name="bank_name" value="bni"
                                               {{ old('bank_name') == 'bni' ? 'checked' : '' }}>
                                        <div class="bank-card text-center">
                                            <img src="{{ asset('assets/img/payments/bni.svg') }}" alt="Logo BNI" class="bank-logo mb-3">
                                            <div class="fw-semibold">Bank BNI</div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            @error('bank_name')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Pilihan E-Wallet --}}
                        <div class="mb-3 ewallet-section {{ old('payment_method') == 'online' ? 'is-visible' : '' }}" id="ewalletSection">
                            <label class="form-label fw-semibold">Pilih Pembayaran Online</label>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="ewallet-option d-block">
                                        <input type="radio" name="ewallet_name" value="dana"
                                               {{ old('ewallet_name') == 'dana' ? 'checked' : '' }}>
                                        <div class="ewallet-card text-center">
                                            <img src="{{ asset('assets/img/payments/dana.svg') }}" alt="Logo DANA" class="ewallet-logo mb-3">
                                            <div class="fw-semibold">DANA</div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="ewallet-option d-block">
                                        <input type="radio" name="ewallet_name" value="ovo"
                                               {{ old('ewallet_name') == 'ovo' ? 'checked' : '' }}>
                                        <div class="ewallet-card text-center">
                                            <img src="{{ asset('assets/img/payments/ovo.svg') }}" alt="Logo OVO" class="ewallet-logo mb-3">
                                            <div class="fw-semibold">OVO</div>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="ewallet-option d-block">
                                        <input type="radio" name="ewallet_name" value="gopay"
                                               {{ old('ewallet_name') == 'gopay' ? 'checked' : '' }}>
                                        <div class="ewallet-card text-center">
                                            <img src="{{ asset('assets/img/payments/gopay.svg') }}" alt="Logo GoPay" class="ewallet-logo mb-3">
                                            <div class="fw-semibold">GoPay</div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            @error('ewallet_name')
                                <div class="text-danger small mt-2">{{ $message }}</div>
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const paymentInputs = document.querySelectorAll('input[name="payment_method"]');
        const bankSection = document.getElementById('bankSection');
        const ewalletSection = document.getElementById('ewalletSection');
        const bankInputs = document.querySelectorAll('input[name="bank_name"]');
        const ewalletInputs = document.querySelectorAll('input[name="ewallet_name"]');

        function togglePaymentDetails() {
            const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
            const isTransfer = selectedPayment && selectedPayment.value === 'transfer';
            const isOnline = selectedPayment && selectedPayment.value === 'online';

            bankSection.classList.toggle('is-visible', isTransfer);
            ewalletSection.classList.toggle('is-visible', isOnline);

            if (!isTransfer) {
                bankInputs.forEach((input) => {
                    input.checked = false;
                });
            }

            if (!isOnline) {
                ewalletInputs.forEach((input) => {
                    input.checked = false;
                });
            }
        }

        paymentInputs.forEach((input) => {
            input.addEventListener('change', togglePaymentDetails);
        });

        togglePaymentDetails();
    });
</script>
@endsection
