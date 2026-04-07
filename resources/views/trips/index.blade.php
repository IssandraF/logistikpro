@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between mb-3 align-items-md-center">
        <h4 class="mb-2 mb-md-0">Daftar Trip</h4>
        <a href="{{ route('trips.create') }}" class="btn btn-primary w-95 w-md-auto">
            <i class="bi bi-plus-circle me-1"></i> Tambah Trip
        </a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm mb-4 border-full">
        <div class="card-body rounded">
            <form id="filterForm" action="{{ route('trips.index') }}" method="GET">
                <div class="row gx-2 gy-2 align-items-center">
                    
                    <!-- Search Input -->
                    <div class="col-12 col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-body-secondary"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control bg-transparent" placeholder="Cari Plat Nomor / Proyek..." value="{{ request('search') }}">
                            @if(request('search') || request('proyek_id') || request('lokasi_proyek_id') || request('lokasi_kuari_id') || request('start_date') || request('end_date'))
                                <a href="{{ route('trips.index') }}" class="btn btn-outline-danger" title="Reset Semua Filter"><i class="bi bi-x-lg"></i></a>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Tampilkan Per Page -->
                    <div class="col-6 col-md-auto ms-md-auto">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-body-secondary small fw-bold">show</span>
                            <select name="per_page" class="form-select bg-transparent" onchange="document.getElementById('filterForm').submit()">
                                <option value="5" {{ request('per_page') == '5' ? 'selected' : '' }}>5</option>
                                <option value="10" {{ request('per_page', 10) == '10' ? 'selected' : '' }}>10</option>
                                <option value="15" {{ request('per_page') == '15' ? 'selected' : '' }}>15</option>
                                <option value="20" {{ request('per_page') == '20' ? 'selected' : '' }}>20</option>
                                <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tombol Modal Filter -->
                    <div class="col-6 col-md-auto">
                        <button type="button" class="btn btn-primary w-100 position-relative" data-bs-toggle="modal" data-bs-target="#filterModal">
                            <i class="bi bi-funnel"></i> Filter Lanjutan
                            @if(request('proyek_id') || request('lokasi_proyek_id') || request('lokasi_kuari_id') || request('start_date') || request('end_date'))
                                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                    <span class="visually-hidden">Filter Aktif</span>
                                </span>
                            @endif
                        </button>
                    </div>
                </div>

                <!-- MODAL FILTER -->
                <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold" id="filterModalLabel"><i class="bi bi-funnel text-primary me-2"></i> Filter Spesifik</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row gy-3">
                                    <div class="col-6">
                                        <label class="form-label text-muted small fw-bold">Mulai Tanggal</label>
                                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label text-muted small fw-bold">Sampai Tanggal</label>
                                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-muted small fw-bold">Pilih Proyek</label>
                                        <select name="proyek_id" class="form-select">
                                            <option value="">-- Semua Proyek --</option>
                                            @foreach($proyeks as $p)
                                                <option value="{{ $p->id }}" {{ request('proyek_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_proyek }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-muted small fw-bold">Lokasi Proyek</label>
                                        <select name="lokasi_proyek_id" class="form-select">
                                            <option value="">-- Semua Lokasi --</option>
                                            @foreach($lokasiProyeks as $lp)
                                                <option value="{{ $lp->id }}" {{ request('lokasi_proyek_id') == $lp->id ? 'selected' : '' }}>{{ $lp->nama_lokasi }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-muted small fw-bold">Asal Kuari</label>
                                        <select name="lokasi_kuari_id" class="form-select">
                                            <option value="">-- Semua Kuari --</option>
                                            @foreach($kuaris as $k)
                                                <option value="{{ $k->id }}" {{ request('lokasi_kuari_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_lokasi }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer pb-2 d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle me-1"></i> Terapkan Filter</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END MODAL -->
            </form>
        </div>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Tgl Muat</th>
                            <th class="text-center">Tgl Bongkar</th>
                            <th class="text-center">Proyek</th>
                            <th class="text-center">Lokasi</th>
                            <th class="text-center">Kuari</th>
                            <th class="text-center">Plat</th>
                            <th class="text-center">Volume</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trips as $trip)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ $trip->tanggal_muat }}</td>
                            <td class="text-center">{{ $trip->tanggal_bongkar }}</td>
                            <td class="text-center">{{ $trip->proyekLokasi->proyek->nama_proyek }}</td>
                            <td class="text-center">{{ $trip->proyekLokasi->lokasiProyek->nama_lokasi }}</td>
                            <td class="text-center">{{ $trip->lokasiKuari->nama_lokasi }}</td>
                            <td class="text-center">{{ $trip->plat_nomor }}</td>
                            <td class="text-center">{{ $trip->volume }}</td>
                            <td class="text-center">Rp {{ number_format($trip->total_harga) }}</td>
                            <td class="text-center">
                                <a href="{{ route('trips.edit',$trip->id) }}"
                                    class="btn btn-warning btn-sm mb-1 mb-md-0">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('trips.destroy',$trip->id) }}"
                                    method="POST"
                                    style="display:inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Hapus?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-3">
        {{ $trips->links() }}
    </div>
</div>
@endsection