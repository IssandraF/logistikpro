@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
            <h4 class="mb-2 mb-md-0">Hutang Kuari</h4>
        </div>
        <div class="d-flex flex-column flex-md-row gap-2 d-print-none mt-3 mt-md-0">
            <a href="{{ route('hutang-kuari.exportCsv', request()->query()) }}" class="btn btn-success shadow-sm w-95 w-md-auto">
                <i class="bi bi-file-earmark-excel"></i> Export Excel (CSV)
            </a>
            <button onclick="window.print()" class="btn btn-secondary shadow-sm w-95 w-md-auto">
                <i class="bi bi-printer"></i> Print / PDF
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('hutang-kuari.index') }}" method="GET" class="row gx-2 gy-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label">Mulai Tanggal DO</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label">Sampai Tanggal DO</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-12 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1 flex-md-grow-0"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('hutang-kuari.index') }}" class="btn btn-secondary flex-grow-1 flex-md-grow-0"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="card-title mb-0 font-weight-bold">Rekapitulasi Tagihan per Kuari</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="30%">Nama Tambang / Kuari</th>
                            <th width="15%">Tarif Material (per Trip)</th>
                            <th width="15%">Total Trip (Rit)</th>
                            <th width="20%">Estimasi Hutang (Rp)</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kuaris as $kuari)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ mb_strtoupper($kuari->nama_lokasi) }}</td>
                                <td class="text-end">Rp {{ number_format($kuari->harga_material_default, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge bg-primary rounded-pill px-3 py-2">
                                        {{ number_format($kuari->trips_count, 0, ',', '.') }} Ritase
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-danger">
                                    Rp {{ number_format($kuari->total_hutang, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('hutang-kuari.show', $kuari->id) }}" class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-eye"></i> Rincian Tagihan
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data Kuari dan Trip.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="4" class="text-end font-weight-bold d-none d-md-table-cell">TOTAL KESELURUHAN HUTANG PENDING :</th>
                            <th colspan="4" class="text-start font-weight-bold d-md-none text-uppercase">TOTAL HUTANG:</th>
                            <th class="text-end text-danger fw-bold fs-5">
                                Rp {{ number_format($kuaris->sum('total_hutang'), 0, ',', '.') }}
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="mt-3 text-muted small">
                <em>* Catatan: Nilai ini hanya kalkulasi estimasi kotor (Outstanding). Belum meliputi logika potong tagihan Hutang vs Kas pembayaran yang sebenarnya (Modul Kas terpisah). Rumus: Total Ritase x Nilai Default Material Kuari.</em>
            </div>
        </div>
    </div>

</div>

<style>
@media print {
    nav, header, aside, .sidebar, .d-print-none, form { display: none !important; }
    .card { border: none !important; box-shadow: none !important; }
    body, html { width: 100%; height: auto; margin: 0; padding: 0; background: #fff; }
    .container-fluid { padding: 0; margin: 0; }
    .table th, .table td { border: 1px solid #000 !important; }
    .table-dark { background-color: #ddd !important; color: #000 !important; -webkit-print-color-adjust: exact; }
}
</style>
@endsection
