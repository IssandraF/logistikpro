@extends('layouts.app')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-auto">
        <a href="{{ route('slip-pembayarans.edit', $slip->id) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Batal / Kembali Edit
        </a>
    </div>
    <div class="col">
        <h2 class="mb-0">Revisi Tagihan & Kalkulasi Harga</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card shadow-sm border-0 mb-4 h-100">
            <div class="card-header bg-warning text-dark fw-bold">
                <h5 class="mb-0">Rincian Trip Berdasarkan Titik Tujuan (Revisi)</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('slip-pembayarans.update', $slip->id) }}" method="POST" id="storeSlipForm">
                    @csrf
                    @method('PUT')
                    
                    <input type="hidden" name="grup_mobil_id" value="{{ $grup->id }}">
                    @foreach($request->trip_ids as $trip_id)
                        <input type="hidden" name="trip_ids[]" value="{{ $trip_id }}">
                    @endforeach

                    @foreach($groupedTrips as $rute => $tripsRoute)
                    @php
                        $volumeTotal = $tripsRoute->sum('volume');
                        // Pre-populate old price if exists
                        $oldHargaBayar = $oldPrices[$rute] ?? 0;
                    @endphp
                    <div class="border rounded p-3 mb-3 bg-light trip-group-container border-warning border-2">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold text-primary mb-0"><i class="bi bi-truck"></i> Rute: {{ $rute }}</h6>
                            <span class="badge bg-secondary">{{ $tripsRoute->count() }} Trip Berhasil Dipilih</span>
                        </div>
                        <ul class="list-group mb-2" style="max-height: 150px; overflow-y: auto;">
                            @foreach($tripsRoute as $trip)
                                <li class="list-group-item d-flex justify-content-between py-1">
                                    <span>M:{{ \Carbon\Carbon::parse($trip->tanggal_muat)->format('d/m') }} B:{{ \Carbon\Carbon::parse($trip->tanggal_bongkar)->format('d/m') }} - <b>{{ $trip->plat_nomor }}</b></span>
                                    <span>Vol: {{ $trip->volume }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="d-flex justify-content-between align-items-center border-top pt-2">
                            <span>Total Volume: <strong>{{ $volumeTotal }}</strong></span>
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <span class="input-group-text">Harga Bayar/Rit Rp</span>
                                <input type="text" name="harga_bayar[{{ $rute }}]" class="form-control harga-input input-harga-mask" data-volume="{{ $volumeTotal }}" value="{{ number_format($oldHargaBayar, 0, '', '') }}" placeholder="0" required>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-danger small"><i class="bi bi-dash-circle"></i> Harga Material per Trip</span>
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <span class="input-group-text bg-white border-danger text-danger">Rp</span>
                                <input type="text" name="harga_material[{{ $rute }}]" class="form-control material-input input-harga-mask border-danger text-danger bg-white" data-jumlah-trip="{{ $tripsRoute->count() }}" placeholder="0" value="0">
                            </div>
                        </div>
                        <div class="text-end mt-2">
                            <div class="text-success fw-bold">
                                Subtotal Kotor: <span class="subtotal-label">Rp 0</span>
                            </div>
                            <small class="text-danger fw-normal">Pot. Material: <span class="potongan-label">- Rp 0</span></small>
                        </div>
                    </div>
                    @endforeach

            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm border-0 mb-4 sticky-top" style="top: 20px;">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Ringkasan & Potongan Kas Bon Revisi</h5>
            </div>
            <div class="card-body bg-light">
                
                <h6 class="mb-3">Informasi Pencair:</h6>
                <table class="table table-sm table-borderless">
                    <tr><td width="35%">Vendor/Grup</td><td>: <strong class="text-primary">{{ $grup->nama_grup }}</strong></td></tr>
                    <tr><td>Tgl Slip Baru</td><td>: {{ date('d M Y') }}</td></tr>
                    <tr>
                        <td>Virtual Sisa Kas Bon</td>
                        <td>: <strong class="text-danger" id="sisaKasBonText">Rp {{ number_format($sisa_kasbon, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>

                <hr>

                <div class="d-flex justify-content-between mb-2 border-bottom pb-2">
                    <span class="fw-bold text-secondary">Total Ongkos Trip (Kotor):</span>
                    <span class="fw-bold fs-5 text-dark" id="grandTotalOngkos">Rp 0</span>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="fw-bold text-danger">Potongan Material:</span>
                    <span class="fw-bold fs-6 text-danger" id="grandTotalMaterial">- Rp 0</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between mb-4 bg-white p-3 rounded border">
                    <span class="fw-bold">Total Bersih Terbaru:</span>
                    <span class="fw-bold fs-4 text-success" id="grandTotalBersih">Rp 0</span>
                </div>

                <button type="submit" id="btnSubmitForm" class="btn btn-warning w-100 py-3 fw-bold fs-5 shadow-sm">
                    <span id="btnText"><i class="bi bi-wallet2"></i> Proses Pembaruan Slip</span>
                    <span id="btnSpinner" class="spinner-border spinner-border-sm d-none ms-2 text-dark" role="status" aria-hidden="true"></span>
                </button>
                <div class="text-center mt-2">
                    <small class="text-muted">Akan mereset & membuat Ulang Catatan Buku Kas ini otomatis.</small>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const formatRupiah = (angka) => {
            return new Intl.NumberFormat('id-ID').format(angka);
        };

        const inputs = document.querySelectorAll('.harga-input');
        const grandTotalOngkosEl = document.getElementById('grandTotalOngkos');
        const grandTotalMaterialEl = document.getElementById('grandTotalMaterial');
        const grandTotalBersihEl = document.getElementById('grandTotalBersih');

        function calculateTotals() {
            let totalOngkos = 0;
            let totalPotonganMaterial = 0;

            const parents = document.querySelectorAll('.trip-group-container');

            parents.forEach(parent => {
                let hgInput = parent.querySelector('.harga-input');
                let matInput = parent.querySelector('.material-input');
                
                let harga = parseFloat(hgInput.value.replace(/\./g, '')) || 0;
                let volume = parseFloat(hgInput.getAttribute('data-volume')) || 0;
                let subtotal = harga * volume;

                let hargaMat = parseFloat(matInput.value.replace(/\./g, '')) || 0;
                let jumlahTrip = parseFloat(matInput.getAttribute('data-jumlah-trip')) || 0;
                let potMaterial = hargaMat * jumlahTrip;
                
                let subEl = parent.querySelector('.subtotal-label');
                if(subEl) subEl.textContent = 'Rp ' + formatRupiah(subtotal);

                let potEl = parent.querySelector('.potongan-label');
                if(potEl) potEl.textContent = '- Rp ' + formatRupiah(potMaterial);

                totalOngkos += subtotal;
                totalPotonganMaterial += potMaterial;
            });

            grandTotalOngkosEl.textContent = 'Rp ' + formatRupiah(totalOngkos);
            if(grandTotalMaterialEl) grandTotalMaterialEl.textContent = '- Rp ' + formatRupiah(totalPotonganMaterial);

            let bersih = totalOngkos - totalPotonganMaterial;
            grandTotalBersihEl.textContent = 'Rp ' + formatRupiah(bersih);
        }

        const maskInputs = document.querySelectorAll('.input-harga-mask');
        maskInputs.forEach(input => {
            if(input.value && input.value !== "0"){
                input.value = formatRupiah(input.value);
            }
            
            input.addEventListener('keyup', function(e) {
                let value = this.value.replace(/[^,\d]/g, '').toString();
                this.value = formatRupiah(value);

                calculateTotals();
            });
        });

        calculateTotals();

        // Loading state on form submit
        const form = document.getElementById('storeSlipForm');
        const btnSubmit = document.getElementById('btnSubmitForm');
        const btnText = document.getElementById('btnText');
        const btnSpinner = document.getElementById('btnSpinner');

        if (form) {
            form.addEventListener('submit', function(e) {
                // If the form is valid, show loading
                if(form.checkValidity()) {
                    btnSubmit.disabled = true;
                    btnText.innerHTML = 'Menyimpan...';
                    btnSpinner.classList.remove('d-none');
                }
            });
        }
    });
</script>
@endpush
@endsection
