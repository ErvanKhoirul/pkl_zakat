@extends('layouts.dashboard')

@section('content')
<div class="container">
    <h3 class="mb-4">
        <i class="bi bi-speedometer2 text-primary"></i>
        Dashboard Jenis Zakat & Transaksi
    </h3>
    {{-- Progress Zakat --}}
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-pie-chart-fill text-success"></i>
                    Progress Penyaluran Zakat
                </h6>

                <p class="mb-1">Terkumpul</p>
                <div class="progress mb-3" style="height: 20px;">
                    <div 
                        class="progress-bar bg-primary"
                        role="progressbar"
                        style="width: {{ $persenTerkumpul }}%;">
                        {{ $persenTerkumpul }}%
                    </div>
                </div>

              <p class="mb-1">Tersalurkan</p>
<div class="progress mb-2" style="height: 20px;">
    <div 
        class="progress-bar bg-success"
        role="progressbar"
        style="width: {{ min($persenTersalurkan, 100) }}%;">
        {{ $persenTersalurkan }}%
    </div>
</div>

@if($persenTersalurkan > 100)
    <small class="text-danger fw-bold">
        ⚠ Penyaluran melebihi dana terkumpul
    </small>
@endif

                <hr>

                <p class="mb-1">
                    <strong>Total Terkumpul:</strong>
                    Rp {{ number_format($totalTerkumpul, 0, ',', '.') }}
                </p>
                <p class="mb-0">
                    <strong>Total Tersalurkan:</strong>
                    Rp {{ number_format($totalDistribusi, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Chart --}}
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-bar-chart-fill text-warning"></i>
                    Grafik Zakat
                </h6>
                <canvas id="zakatChart" height="140"></canvas>
            </div>
        </div>
    </div>
</div>

    {{-- Filter Bulan --}}
    <form method="GET" action="{{ route('dashboard.index') }}" class="mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-md-3">
                <div class="input-group">
                    <span class="input-group-text bg-primary text-white">
                        <i class="bi bi-calendar-event"></i>
                    </span>
                    <input type="month" name="bulan" value="{{ $bulan }}" class="form-control">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>
            </div>
        </div>
       

    </form>

    {{-- Statistik --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-layers-fill text-primary fs-1 mb-2"></i>
                    <h6 class="fw-bold">Total Jenis Zakat</h6>
                    <p class="h4 mb-0">{{ $totalJenisZakat }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-person-badge-fill text-success fs-1 mb-2"></i>
                    <h6 class="fw-bold">Total Muzzaki</h6>
                    <p class="h4 mb-0">{{ $totalMuzzaki }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-people-fill text-warning fs-1 mb-2"></i>
                    <h6 class="fw-bold">Total Mustahik</h6>
                    <p class="h4 mb-0">{{ $totalMustahik }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-cash-stack text-danger fs-1 mb-2"></i>
                    <h6 class="fw-bold">Total Distribusi</h6>
                    <p class="h4 mb-0">Rp {{ number_format($totalDistribusi, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Jenis Zakat --}}
    <h4 class="mt-4 mb-3">
        <i class="bi bi-list-ul text-primary"></i> Daftar Jenis Zakat
    </h4>
    <div class="table-responsive">
        <table class="table table-bordered align-middle shadow-sm">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Jenis Zakat</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Ditambahkan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jenisZakatList as $key => $jenis)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><i class="bi bi-archive"></i> {{ $jenis->jenis_zakat }}</td>
                        <td>{{ $jenis->description ?? '-' }}</td>
                        <td><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($jenis->created_at)->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada jenis zakat yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Transaksi Zakat Terakhir --}}
    <h4 class="mt-5 mb-3">
        <i class="bi bi-currency-exchange text-success"></i> Transaksi Zakat Terakhir
    </h4>
    <div class="table-responsive">
        <table class="table table-bordered align-middle shadow-sm">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Muzzaki</th>
                    <th>Jenis Zakat</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestTransaksis as $key => $transaksi)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><i class="bi bi-person-circle"></i> {{ $transaksi->donor->nama ?? '-' }}</td>
                        <td>{{ $transaksi->jenisZakat->jenis_zakat ?? '-' }}</td>
                        <td><i class="bi bi-cash"></i> Rp {{ number_format($transaksi->amount, 0, ',', '.') }}</td>
                        <td><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada transaksi zakat yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mustahik yang belum menerima zakat --}}
   <h4 class="mt-5 mb-3">
    <i class="bi bi-exclamation-triangle-fill text-warning"></i>
    Mustahik Belum Menerima Zakat
</h4>

<div class="table-responsive">
    <table class="table table-bordered align-middle shadow-sm">
        <thead class="table-light">
            <tr>
                <th width="60">No</th>
                <th>Nama Mustahik</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mustahikBelumDibantu as $mustahik)
                <tr>
                    <td class="text-center">
                        {{ $mustahikBelumDibantu->firstItem() + $loop->index }}
                    </td>
                    <td>
                        <i class="bi bi-person-fill"></i>
                        {{ $mustahik->name }}
                    </td>
                    <td>{{ $mustahik->category }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">
                        Semua mustahik sudah menerima zakat bulan ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- PAGINATION --}}
<div class="d-flex justify-content-center mt-3">
    {{ $mustahikBelumDibantu->onEachSide(1)->links() }}
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('zakatChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Terkumpul', 'Tersalurkan'],
        datasets: [{
            label: 'Jumlah (Rp)',
            data: [
                {{ $totalTerkumpul }},
                {{ $totalDistribusi }}
            ],
            backgroundColor: [
                'rgba(13, 110, 253, 0.8)',
                'rgba(25, 135, 84, 0.8)'
            ],
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

@endsection
