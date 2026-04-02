@extends('layouts.user')

@section('content')

<style>
    .stat-card {
        border: none;
        border-radius: 20px;
        padding: 25px;
        background: #ffffff;
        transition: 0.3s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    }
    .quick-action {
        border-radius: 18px;
        padding: 18px;
        cursor: pointer;
        transition: 0.25s;
        background: #f8f9fa;
    }
    .quick-action:hover {
        background: #eef3ff;
        transform: translateY(-4px);
    }
</style>

<div class="container">

    <!-- Header -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">Dashboard Zakat</h2>
        <p class="text-muted">Sistem Informasi Zakat, Infak, dan Sedekah</p>
    </div>

    <!-- Row Statistik -->
    <div class="row g-4">

        <!-- Total Zakat -->
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-secondary">Total Zakat Masuk</h6>
                        <h3 class="fw-bold text-success">{{ number_format($totalZakat,0,',','.') }} Rp</h3>
                    </div>
                    <i class="bi bi-wallet2 text-success" style="font-size:50px;"></i>
                </div>
            </div>
        </div>

        <!-- Muzakki -->
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-secondary">Jumlah Muzakki</h6>
                        <h3 class="fw-bold text-primary">{{ $totalMuzakki }}</h3>
                    </div>
                    <i class="bi bi-person-badge-fill text-primary" style="font-size:50px;"></i>
                </div>
            </div>
        </div>

        <!-- Mustahik -->
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-secondary">Jumlah Mustahik</h6>
                        <h3 class="fw-bold text-warning">{{ $totalMustahik }}</h3>
                    </div>
                    <i class="bi bi-people-fill text-warning" style="font-size:50px;"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="mt-5">
        <h5 class="fw-bold mb-3">Aksi Cepat</h5>


            <div class="col-md-3">
                <a href="{{ route('donors.create') }}" class="text-decoration-none text-dark">
                    <div class="quick-action shadow-sm text-center">
                        <i class="bi bi-person-plus fs-1 text-success"></i>
                        <p class="mt-2 fw-bold">Tambah Muzakki</p>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('recipients.create') }}" class="text-decoration-none text-dark">
                    <div class="quick-action shadow-sm text-center">
                        <i class="bi bi-people fs-1 text-warning"></i>
                        <p class="mt-2 fw-bold">Tambah Mustahik</p>
                    </div>
                </a>
            </div>

                 <div class="col-md-3">
                <a href="{{ route('report.index') }}" class="text-decoration-none text-dark">
                    <div class="quick-action shadow-sm text-center">
                        <i class="bi bi-file-earmark-bar-graph fs-1 text-danger"></i>
                        <p class="mt-2 fw-bold">Laporan</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Chart + Progress -->
    <div class="row mt-5 g-4">

        <!-- Chart -->
        <div class="col-md-8">
            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold">Grafik Zakat Masuk per Bulan</h5>
                </div>
                <div class="card-body">
                    <canvas id="zakatChart" height="130"></canvas>
                </div>
            </div>
        </div>

        <!-- Progress -->
        <div class="col-md-4">
            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold">Progress Penyaluran Zakat</h5>
                </div>
                <div class="card-body">

                    <p class="mb-1">Terkumpul</p>
                    <div class="progress mb-3" style="height: 15px;">
                        <div class="progress-bar bg-primary" style="width: {{ $persenTerkumpul }}%"></div>
                    </div>

                    <p class="mb-1">Tersalurkan</p>
                    <div class="progress mb-3" style="height: 15px;">
                        <div class="progress-bar bg-success" style="width: {{ $persenTersalurkan }}%"></div>
                    </div>

                    <h6 class="fw-bold mt-3">Total Tersalurkan</h6>
                    <h3 class="text-success fw-bold">
                        {{ number_format($totalTersalurkan,0,',','.') }} Rp
                    </h3>

                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row mt-5">
        <div class="col-md-12">

            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-white border-0 d-flex justify-content-between">
                    <h5 class="fw-bold">Aktivitas Terbaru</h5>
                </div>

                <div class="card-body">
                    <ul class="list-group list-group-flush">

                        @forelse($zakatTerbaru as $z)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $z->nama }}</strong> - {{ $z->jenis_zakat }}
                                    <br>
                                    <small class="text-muted">
                                        {{ $z->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                <span class="fw-bold text-success">
                                    {{ number_format($z->jumlah,0,',','.') }} Rp
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted">
                                Belum ada aktivitas
                            </li>
                        @endforelse

                    </ul>
                </div>
            </div>

        </div>
    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('zakatChart');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($bulan),
            datasets: [{
                label: 'Zakat Masuk',
                data: @json($dataBulanan),
                borderWidth: 3,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.2)',
                fill: true,
                tension: 0.4
            }]
        }
    });
</script>

@endsection
