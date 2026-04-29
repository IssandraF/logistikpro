@extends('layouts.app')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-auto">
        <a href="{{ route('slip-pembayarans.show', $slip->id) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Slip
        </a>
    </div>
    <div class="col">
        <h2 class="mb-0">Edit Slip Pembayaran: {{ $slip->nomor_slip }}</h2>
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
        <form action="{{ route('slip-pembayarans.edit', $slip->id) }}" method="GET" class="row gx-2 gy-3 align-items-end">
            <!-- Filter retains logic -->
            <div class="col-12 col-md-3">
                <label class="form-label text-primary fw-bold">Filter Proyek Tambahan</label>
                <select name="proyek_id" class="form-select border-primary">
                    <option value="">-- Semua Proyek --</option>
                    @foreach($proyeks as $proyek)
                        <option value="{{ $proyek->id }}" {{ request('proyek_id') == $proyek->id ? 'selected' : '' }}>{{ $proyek->nama_proyek }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Tanggal Bongkar</label>
                <input type="date" name="tanggal_bongkar" class="form-control" value="{{ request('tanggal_bongkar') }}">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label">Plat Nomor</label>
                <input type="text" name="plat_nomor" class="form-control" placeholder="B 1234 CD" value="{{ request('plat_nomor') }}">
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1 flex-md-grow-0"><i class="bi bi-search"></i> Cari</button>
                <a href="{{ route('slip-pembayarans.edit', $slip->id) }}" class="btn btn-secondary flex-grow-1 flex-md-grow-0"><i class="bi bi-arrow-clockwise"></i> Reset</a>
            </div>
        </form>
    </div>
</div>

@if($trips->count() > 0)
<div class="card shadow-sm border-0 bg-white">
    <div class="card-body">
        <form action="{{ route('slip-pembayarans.updatePreview', $slip->id) }}" method="POST">
            @csrf

            <div class="row mb-4 bg-light p-3 rounded">
                <div class="col-md-6">
                    <label for="grup_mobil_id" class="form-label fw-bold text-primary">Grup Vendor Lama:</label>
                    <select name="grup_mobil_id" class="form-select border-primary bg-white" required>
                        @foreach($grups as $grup)
                            <option value="{{ $grup->id }}" {{ $slip->grup_mobil_id == $grup->id ? 'selected' : '' }}>{{ $grup->nama_grup }} (PIC: {{ $grup->nama_pic }})</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Awas! Mengganti grup berarti merevisi Kas Bon ke grup yang baru.</small>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" class="btn btn-warning fw-bold w-100">
                        Lanjut ke Pratinjau Revisi <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>

            <h5 class="mb-3">Daftar Trip: Hapus Centang untuk Mengeluarkan, Centang untuk Menambahkan</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tripTable">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">
                                <input class="form-check-input" type="checkbox" id="checkAll" checked>
                            </th>
                            <th class="text-center">Tgl Muat</th>
                            <th class="text-center">Tgl Bongkar</th>
                            <th>Plat Nomor</th>
                            <th>Kuari Asal</th>
                            <th>Proyek Tujuan</th>
                            <th class="text-end">Volume</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trips as $trip)
                        @php
                            $isSelected = $trip->slip_pembayaran_id == $slip->id;
                        @endphp
                        <tr class="{{ $isSelected ? 'table-warning' : '' }}">
                            <td class="text-center">
                                <input class="form-check-input trip-checkbox" type="checkbox" name="trip_ids[]" value="{{ $trip->id }}" {{ $isSelected ? 'checked' : '' }}>
                            </td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($trip->tanggal_muat)->format('d/m/Y') }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($trip->tanggal_bongkar)->format('d/m/Y') }}</td>
                            <td class="fw-bold">{{ $trip->plat_nomor }}</td>
                            <td>{{ $trip->lokasiKuari->nama_lokasi ?? '-' }}</td>
                            <td>{{ $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? '-' }}</td>
                            <td class="text-end">{{ $trip->volume }}</td>
                            <td class="text-center">
                                @if($isSelected)
                                    <span class="badge bg-success">Di dalam slip ini</span>
                                @else
                                    <span class="badge bg-secondary">Belum terbayar</span>
                                @endif
                            </td>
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
    document.getElementById('checkAll').addEventListener('change', function(e) {
        let checkboxes = document.querySelectorAll('.trip-checkbox');
        checkboxes.forEach(function(cb) {
            cb.checked = e.target.checked;
        });
    });
</script>
@endpush
@else
    <div class="alert alert-info text-center py-4">
        Tidak ada Trip yang relevan ditemukan.
    </div>
@endif

@endsection
