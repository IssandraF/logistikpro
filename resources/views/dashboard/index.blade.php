@extends('layouts.app')

@section('content')
<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-speedometer2 me-2"></i> Dashboard LogistikPro</h4>
        <div>
            <span class="text-muted small">Update Terakhir: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</span>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow-sm border-0 h-100">
                <div class="card-body position-relative overflow-hidden">
                    <h5 class="card-title fw-normal opacity-75">Sisa Piutang Proyek</h5>
                    <h2 class="mb-0 fw-bold pb-2">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</h2>
                    <i class="bi bi-building position-absolute opacity-25" style="font-size: 5rem; top: -10px; right: -10px;"></i>
                </div>
                <div class="card-footer bg-white bg-opacity-10 border-0">
                    <small>Total belum dibayar oleh seluruh proyek</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-warning text-dark shadow-sm border-0 h-100">
                <div class="card-body position-relative overflow-hidden">
                    <h5 class="card-title fw-normal opacity-75">Sisa Hutang Kuari</h5>
                    <h2 class="mb-0 fw-bold pb-2">Rp {{ number_format($totalHutang, 0, ',', '.') }}</h2>
                    <i class="bi bi-truck position-absolute opacity-25" style="font-size: 5rem; top: -10px; right: -10px;"></i>
                </div>
                <div class="card-footer bg-white bg-opacity-10 border-0 text-dark">
                    <small>Total tagihan material belum lunas</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white shadow-sm border-0 h-100">
                <div class="card-body position-relative overflow-hidden">
                    <h5 class="card-title fw-normal opacity-75">Saldo Kas Saat Ini</h5>
                    <h2 class="mb-0 fw-bold pb-2">Rp {{ number_format($saldoKas, 0, ',', '.') }}</h2>
                    <i class="bi bi-wallet2 position-absolute opacity-25" style="font-size: 5rem; top: -10px; right: -10px;"></i>
                </div>
                <div class="card-footer bg-white bg-opacity-10 border-0">
                    <small>Total Kas Masuk dikurangi Kas Keluar</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart-line me-2"></i> Grafik Trip 7 Hari Terakhir</h6>
                </div>
                <div class="card-body">
                    <canvas id="tripChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100 bg-dark text-white text-center d-flex align-items-center justify-content-center p-4">
				<div class="card-body d-flex flex-column justify-content-center w-100">
					<i class="bi bi-rocket-takeoff text-primary mb-3" style="font-size: 4rem;"></i>
					<h5 class="fw-bold mb-3">Selamat Datang di LogistikPro</h5>
					<p class="small text-light opacity-75 mb-0">Kelola master data, pantau transaksi trip harian, dan buat invoice tagihan dalam satu platform yang terintegrasi.</p>
				</div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('tripChart').getContext('2d');
        
        // Data dari Controller
        const labels = {!! json_encode($days) !!};
        const data = {!! json_encode($tripCounts) !!};

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Trip (Ritase)',
                    data: data,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0 // Menghindari angka desimal pada sumbu Y (karena jumlah trip pasti bulat)
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false // Sembunyikan legenda jika hanya 1 dataset
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
