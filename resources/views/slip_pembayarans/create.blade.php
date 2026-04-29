@extends('layouts.app')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-auto">
        <a href="{{ route('slip-pembayarans.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="col">
        <h2 class="mb-0">Pilih Trip & Grup Vendor</h2>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0">Filter Pencarian Trip (Belum Dibayar)</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('slip-pembayarans.create') }}" method="GET" class="row gx-2 gy-3 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label text-primary fw-bold">Pilih Proyek (Wajib)</label>
                <select name="proyek_id" class="form-select border-primary" required>
                    <option value="">-- Pilih Proyek Dahulu --</option>
                    @foreach($proyeks as $proyek)
                        <option value="{{ $proyek->id }}" {{ request('proyek_id') == $proyek->id ? 'selected' : '' }}>{{ $proyek->nama_proyek }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Tanggal Bongkar(Batas)</label>
                <input type="date" name="tanggal_bongkar" class="form-control" value="{{ request('tanggal_bongkar') }}">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Plat Nomor</label>
                <input type="text" name="plat_nomor" class="form-control" placeholder="B 1234 CD" value="{{ request('plat_nomor') }}">
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1 flex-md-grow-0"><i class="bi bi-search"></i> Cari</button>
                <a href="{{ route('slip-pembayarans.create') }}" class="btn btn-secondary flex-grow-1 flex-md-grow-0"><i class="bi bi-arrow-clockwise"></i> Reset</a>
            </div>
        </form>
    </div>
</div>

@if($trips->count() > 0)
<div class="card shadow-sm border-0 bg-white">
    <div class="card-body">
        <form action="{{ route('slip-pembayarans.preview') }}" method="POST">
            @csrf

            <div class="row mb-4 bg-light p-3 rounded">
                <div class="col-md-6">
                    <label for="grup_mobil_id" class="form-label fw-bold text-primary">Tagihkan/Bayarkan Kepada Grup Vendor: <span class="text-danger">*</span></label>
                    <select name="grup_mobil_id" id="grupMobilSelect" class="form-select border-primary" required>
                        <option value="">-- Pilih Grup Vendor Penerima Pendapatan --</option>
                        @foreach($grups as $grup)
                            <option value="{{ $grup->id }}">{{ $grup->nama_grup }} (PIC: {{ $grup->nama_pic }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">
                        Buat Rincian Tagihan (Lanjut ke Kalkulasi) <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Daftar Trip Belum Dibayar</h5>
                <span class="badge bg-primary fs-6 px-3 py-2" id="selectedCount">0 Trip Terpilih</span>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tripTable">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">
                                <input class="form-check-input" type="checkbox" id="checkAll">
                            </th>
                            <th class="text-center">Tgl Muat</th>
                            <th class="text-center">Tgl Bongkar</th>
                            <th>Plat Nomor</th>
                            <th>Kuari Asal</th>
                            <th>Proyek Tujuan</th>
                            <th class="text-end">Volume</th>
                            <th class="text-end text-muted">Hrg Tagih Lama(Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trips as $trip)
                        <tr>
                            <td class="text-center">
                                <input class="form-check-input trip-checkbox" type="checkbox" name="trip_ids[]" value="{{ $trip->id }}" data-plat="{{ $trip->plat_nomor }}">
                            </td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($trip->tanggal_muat)->format('d/m/Y') }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($trip->tanggal_bongkar)->format('d/m/Y') }}</td>
                            <td class="fw-bold">{{ $trip->plat_nomor }}</td>
                            <td>{{ $trip->lokasiKuari->nama_lokasi ?? '-' }}</td>
                            <td>{{ $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? '-' }}</td>
                            <td class="text-end">{{ $trip->volume }}</td>
                            <td class="text-end text-muted"><small>{{ number_format($trip->harga_trip, 0, ',', '.') }}</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </form>
    </div>
</div>

@push('scripts')
<script>
    function updateSelectedCount() {
        let count = document.querySelectorAll('.trip-checkbox:checked').length;
        document.getElementById('selectedCount').textContent = count + ' Trip Terpilih';
    }

    // Attach to manual checkbox clicks
    document.querySelectorAll('.trip-checkbox').forEach(function(cb) {
        cb.addEventListener('change', updateSelectedCount);
    });

    document.getElementById('checkAll').addEventListener('change', function(e) {
        let checkboxes = document.querySelectorAll('.trip-checkbox');
        checkboxes.forEach(function(cb) {
            cb.checked = e.target.checked;
        });
        updateSelectedCount();
    });

    document.getElementById('grupMobilSelect').addEventListener('change', function(e) {
        let vendorId = this.value;
        if (!vendorId) return;

        fetch(`/api/grup-mobil/${vendorId}/plat-nomors`)
            .then(response => response.json())
            .then(plates => {
                let checkboxes = document.querySelectorAll('.trip-checkbox');
                let foundMatch = false;
                checkboxes.forEach(function(cb) {
                    if (plates.includes(cb.getAttribute('data-plat'))) {
                        cb.checked = true;
                        foundMatch = true;
                    } else {
                        cb.checked = false; 
                    }
                });
                
                if (foundMatch) {
                    let allChecked = Array.from(checkboxes).every(cb => cb.checked);
                    document.getElementById('checkAll').checked = allChecked;
                } else {
                    document.getElementById('checkAll').checked = false;
                }
                
                updateSelectedCount();
            })
            .catch(error => console.error('Error fetching plat nomors:', error));
    });

    // Run once on load just in case
    updateSelectedCount();
</script>
@endpush
@else
    <div class="alert alert-info text-center py-4">
        Tidak ada Trip yang belum terbayar atau sesuai filter Anda.
    </div>
@endif

@endsection

