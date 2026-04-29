@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex flex-row justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Trip</h4>
    <div class="d-flex">
        <!-- Button trigger for mass edit form -->
        <form id="massEditLauncher" action="{{ route('trips.mass.edit') }}" method="POST" class="me-2" style="display: none;">
            @csrf
            <input type="hidden" name="trip_ids" id="massEditTripIds">
            <button type="submit" class="btn btn-warning fw-bold">
                <i class="bi bi-pencil-square me-1"></i> Edit Massal (<span id="massEditCount">0</span>)
            </button>
        </form>

        <button type="button" class="btn btn-secondary me-2" data-bs-toggle="modal" data-bs-target="#printFilterModal">
            <i class="bi bi-printer me-1"></i> <span class="d-none d-sm-inline">Print Rekap</span>
        </button>
        <a href="{{ route('trips.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> <span class="d-none d-sm-inline">Tambah Trip</span>
        </a>
    </div>
</div>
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
                            <th class="text-center" style="width: 40px;">
                                <input class="form-check-input" type="checkbox" id="selectAllTrips" title="Pilih Semua di Halaman Ini">
                            </th>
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
                            <td class="text-center">
                                <input class="form-check-input trip-checkbox" type="checkbox" value="{{ $trip->id }}" 
                                    @if($trip->invoice_id) disabled title="Sudah Masuk Invoice" @endif>
                            </td>
                            <td class="text-center">{{ $loop->iteration + $trips->firstItem() - 1 }}</td>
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

    <!-- MODAL PRINT FILTER -->
    <div class="modal fade" id="printFilterModal" tabindex="-1" aria-labelledby="printFilterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="printFilterModalLabel"><i class="bi bi-printer text-secondary me-2"></i> Cetak Rekapitulasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('trips.print') }}" method="GET" target="_blank">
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
                                <label class="form-label text-muted small fw-bold">Pilih Proyek (Opsional)</label>
                                <select name="proyek_id" class="form-select">
                                    <option value="">-- Semua Proyek --</option>
                                    @foreach($proyeks as $p)
                                        <option value="{{ $p->id }}" {{ request('proyek_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_proyek }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">Pencarian / Plat (Opsional)</label>
                                <input type="text" name="search" class="form-control" placeholder="Cari Plat Nomor atau Keyword..." value="{{ request('search') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">Urutkan Berdasarkan</label>
                                <select name="sort_by" class="form-select">
                                    <option value="abjad">Berurutan Abjad (Plat Nomor)</option>
                                    <option value="input">Berdasarkan Input (Urutan Input)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">Nama Pengirim (Ditampilkan di Tanda Tangan)</label>
                                <input type="text" name="nama_pengirim" class="form-control" placeholder="Opsional...">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pb-2 d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                        <div>
                            <button type="submit" formaction="{{ route('trips.exportExcelRekap') }}" class="btn btn-success px-4"><i class="bi bi-file-earmark-excel me-1"></i> Excel</button>
                            <button type="submit" formaction="{{ route('trips.print') }}" class="btn btn-primary px-4"><i class="bi bi-printer me-1"></i> Cetak PDF</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
@if(session('clear_selected_trips'))
    sessionStorage.removeItem('selectedTrips');
@endif

document.addEventListener('DOMContentLoaded', function() {
    // Persistent Selection Logic
    const SESSION_KEY = 'selectedTrips';
    let selectedTrips = JSON.parse(sessionStorage.getItem(SESSION_KEY)) || [];

    const checkboxes = document.querySelectorAll('.trip-checkbox:not(:disabled)');
    const selectAllCheckbox = document.getElementById('selectAllTrips');
    const massEditLauncher = document.getElementById('massEditLauncher');
    const massEditCount = document.getElementById('massEditCount');
    const massEditTripIds = document.getElementById('massEditTripIds');

    function updateUI() {
        // Update count text
        massEditCount.textContent = selectedTrips.length;
        
        // Show/hide bulk edit button
        if(selectedTrips.length > 0) {
            massEditLauncher.style.display = 'block';
        } else {
            massEditLauncher.style.display = 'none';
        }

        // Sync hidden input
        massEditTripIds.value = selectedTrips.join(',');

        // Determine state of "Select All" checkbox
        if (checkboxes.length > 0) {
            const allCheckedOnPage = Array.from(checkboxes).every(cb => selectedTrips.includes(cb.value));
            const someCheckedOnPage = Array.from(checkboxes).some(cb => selectedTrips.includes(cb.value));
            selectAllCheckbox.checked = allCheckedOnPage;
            selectAllCheckbox.indeterminate = !allCheckedOnPage && someCheckedOnPage;
        } else {
            selectAllCheckbox.checked = false;
        }
    }

    // Initialize checkboxes on page load based on session
    checkboxes.forEach(cb => {
        if(selectedTrips.includes(cb.value)) {
            cb.checked = true;
        }

        // Add change listener
        cb.addEventListener('change', function() {
            if(this.checked) {
                if(!selectedTrips.includes(this.value)) selectedTrips.push(this.value);
            } else {
                selectedTrips = selectedTrips.filter(id => id !== this.value);
            }
            sessionStorage.setItem(SESSION_KEY, JSON.stringify(selectedTrips));
            updateUI();
        });
    });

    // Select All
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const isChecked = this.checked;
            checkboxes.forEach(cb => {
                cb.checked = isChecked;
                if(isChecked) {
                    if(!selectedTrips.includes(cb.value)) selectedTrips.push(cb.value);
                } else {
                    selectedTrips = selectedTrips.filter(id => id !== cb.value);
                }
            });
            sessionStorage.setItem(SESSION_KEY, JSON.stringify(selectedTrips));
            updateUI();
        });
    }

    // Reset selection if form is submitted successfully (optional)
    massEditLauncher.addEventListener('submit', function() {
        // We do NOT clear session storage here in case they hit back, 
        // the clearing happens after successful update. 
        // Although passing array could exceed URI length on GET, we are using POST.
    });

    // Initialize UI
    updateUI();
});
</script>
@endsection