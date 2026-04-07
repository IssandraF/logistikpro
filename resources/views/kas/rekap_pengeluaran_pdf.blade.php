@extends('layouts.app')

@section('content')
<div class="container pb-5">
    <div class="row align-items-center mb-4">
        <div class="col-auto">
            <a href="{{ route('kas.index') }}" class="btn btn-secondary shadow-sm">
                <i class="bi bi-arrow-left"></i> Kembali ke Kas
            </a>
        </div>
        <div class="col text-end">
            <button onclick="window.print()" class="btn btn-primary shadow-sm px-4">
                <i class="bi bi-printer"></i> Cetak A4
            </button>
        </div>
    </div>

    <div class="card shadow-lg border-0 mx-auto" style="max-width: 900px;" id="printArea">
        <div class="card-body p-md-5">
            <!-- Kop / Header -->
            <div class="d-flex justify-content-between border-bottom pb-4 mb-4">
                <div>
                    <h2 class="fw-bold text-primary mb-1">PT. LOGISTIK PRO</h2>
                    <p class="text-muted mb-0">Laporan Rekapitulasi Kas Keluar (Pengeluaran)</p>
                </div>
                <div class="text-end">
                    <h5 class="fw-bold text-muted">Periode: {{ $request->start_date ?? 'Awal' }} s/d {{ $request->end_date ?? 'Akhir' }}</h5>
                </div>
            </div>

            <h3 class="mb-4 text-secondary border-bottom pb-2">A. Pembayaran Material (Kuari)</h3>
            @forelse($ringkasanKuari as $kuariId => $data)
            <div class="mb-5 border-bottom pb-4">
                <h4 class="fw-bold text-dark mb-3"><i class="bi bi-cone-striped me-2"></i>Kuari: {{ $data['kuari']->nama_lokasi }}</h4>
                <div class="row mb-3 bg-light p-3 rounded">
                    <div class="col-md-4">
                        <span class="text-muted">Total Hutang Keseluruhan:</span><br>
                        <strong class="fs-5">Rp {{ number_format($data['total_hutang'], 0, ',', '.') }}</strong>
                    </div>
                    <div class="col-md-4 border-start">
                        <span class="text-muted">Total Kas Keluar (Dibayar):</span><br>
                        <strong class="fs-5 text-success">Rp {{ number_format($data['total_dibayar'], 0, ',', '.') }}</strong>
                    </div>
                    <div class="col-md-4 border-start">
                        <span class="text-muted">Sisa Hutang:</span><br>
                        <strong class="fs-5 text-danger">Rp {{ number_format($data['sisa_hutang'], 0, ',', '.') }}</strong>
                    </div>
                </div>

                <h6 class="text-primary fw-bold text-uppercase mb-2">Riwayat Pembayaran ke Kuari</h6>
                <table class="table table-sm table-bordered">
                    <thead class="bg-light">
                        <tr>
                            <th width="15%" class="text-center">Tanggal</th>
                            <th>Keterangan</th>
                            <th width="25%" class="text-end">Nominal Keluar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['riwayat'] as $kas)
                        <tr>
                            <td class="text-center">{{ \Carbon\Carbon::parse($kas->tanggal)->format('d-m-Y') }}</td>
                            <td>{{ $kas->keterangan }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($kas->nominal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @empty
            <p class="text-muted fst-italic">Tidak ada pengeluaran/pembayaran ke kuari pada periode ini.</p>
            @endforelse

            <h3 class="mb-4 mt-5 text-secondary border-bottom pb-2">B. Pengeluaran Lainnya (Ongkos Vendor & Operasional)</h3>
            @if($kasLainnya->count() > 0)
            <div class="mb-5">
                <div class="row mb-3 bg-light p-3 rounded">
                    <div class="col-12">
                        <span class="text-muted">Total Pengeluaran Lain:</span><br>
                        <strong class="fs-5 text-warning">Rp {{ number_format($kasLainnya->sum('nominal'), 0, ',', '.') }}</strong>
                    </div>
                </div>
                <table class="table table-sm table-bordered">
                    <thead class="bg-light">
                        <tr>
                            <th width="15%" class="text-center">Tanggal</th>
                            <th>Keterangan</th>
                            <th width="25%" class="text-end">Nominal Keluar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kasLainnya as $kas)
                        <tr>
                            <td class="text-center">{{ \Carbon\Carbon::parse($kas->tanggal)->format('d-m-Y') }}</td>
                            <td>{{ $kas->keterangan }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($kas->nominal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted fst-italic">Tidak ada pengeluaran kas lainnya pada periode ini.</p>
            @endif

        </div>
    </div>
</div>

<style>
    @media print {
        body { background-color: #f8f9fa !important; }
        .navbar, .btn, footer, .sidebar { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        .container { max-width: 100% !important; padding: 0 !important; }
        #printArea { width: 100% !important; margin: 0 !important; }
        @page { margin: 10mm; }
    }
</style>
@endsection
