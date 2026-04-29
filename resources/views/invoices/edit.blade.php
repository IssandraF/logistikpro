@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <div>
            <h4 class="mb-0">Edit Rincian Invoice: {{ $invoice->nama_invoice }}</h4>
            <span class="badge bg-secondary">Proyek: {{ $invoice->proyek->nama_proyek ?? '-' }} | Jasa: {{ $invoice->jenisJasa->nama_js ?? '-' }}</span>
        </div>
        <a href="{{ route('invoices.index') }}" class="btn btn-secondary mt-2">Batal & Kembali</a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="alert alert-warning mb-4 shadow-sm border-0">
        <i class="bi bi-info-circle-fill me-2"></i> <strong>Mode Edit Trip.</strong><br>
        Centang/hapus centang pada tabel di bawah untuk <strong>menambah Trip bebas</strong> atau <strong>membuang Trip salah</strong> ke tagihan ini. Total harga akan dikalkulasi ulang!
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-bold py-3"><i class="bi bi-card-checklist me-2"></i> Ketersediaan Trip Terkait</div>
        <div class="card-body">
            
            @if($trips->isEmpty())
                <div class="alert alert-info">Aneh, tidak ada satupun Trip (bahkan Trip aslinya) yang terkait pada sistem untuk proyek ini.</div>
            @else
                <form method="POST" action="{{ route('invoices.update', $invoice->id) }}" id="invoiceForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Nomor Invoice <span class="text-danger">*</span></label>
                            <input type="text" name="nama_invoice" class="form-control @error('nama_invoice') is-invalid @enderror" value="{{ old('nama_invoice', $invoice->nama_invoice) }}" required>
                            @error('nama_invoice')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Tanggal Invoice <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_invoice" class="form-control @error('tanggal_invoice') is-invalid @enderror" value="{{ old('tanggal_invoice', \Carbon\Carbon::parse($invoice->tanggal_invoice)->format('Y-m-d')) }}" required>
                            @error('tanggal_invoice')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Perusahaan / Owner <span class="text-danger">*</span></label>
                            <select name="owner_id" class="form-select @error('owner_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Perusahaan --</option>
                                @foreach($owners as $owner)
                                    <option value="{{ $owner->id }}" {{ (old('owner_id', $invoice->owner_id) == $owner->id) ? 'selected' : '' }}>
                                        {{ mb_strtoupper($owner->nama) }} (Bank {{ $owner->nama_bank }})
                                    </option>
                                @endforeach
                            </select>
                            @error('owner_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nama Penandatangan Invoice <span class="text-muted">(Opsional)</span></label>
                        <input type="text" name="nama_ttd" class="form-control @error('nama_ttd') is-invalid @enderror" value="{{ old('nama_ttd', $invoice->nama_ttd) }}" placeholder="Kosongkan jika menggunakan nama pemilik perusahaan bawaan">
                        @error('nama_ttd')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Ubah Tujuan Invoice (Kepada) <span class="text-muted">(Opsional)</span></label>
                        <input type="text" name="kepada_custom" class="form-control @error('kepada_custom') is-invalid @enderror" value="{{ old('kepada_custom', $invoice->kepada_custom) }}" placeholder="INI YANG DI UBAH (Kosongkan jika menggunakan nama proyek bawaan)">
                        @error('kepada_custom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-secondary mb-4 border-1 border-secondary">
                        <div class="form-check form-switch fs-5 mb-2">
                            <input class="form-check-input" type="checkbox" id="is_potong_material" name="is_potong_material" value="1" 
                            {{ $invoice->is_potong_material ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="is_potong_material">
                                Aktifkan Pemotongan Harga Material (Otomatis per Kuari)
                            </label>
                        </div>
                        
                        <div id="quarry-override-section" class="card card-body border-warning bg-light mt-3" style="display:none;">
                            <h6 class="fw-bold text-warning mb-3"><i class="bi bi-tools"></i> Konfigurasi Harga Material Per Kuari</h6>
                            <div id="quarry-inputs-list">
                                </div>
                            <div class="mt-2 text-end fw-bold border-top pt-2">
                                Total Potongan Keseluruhan: <span id="totalPotonganDisplay" class="text-danger">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tableTrips" class="table table-hover table-bordered mb-3 align-middle w-100">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th width="5%" class="text-center align-middle" data-orderable="false">
                                        <input class="form-check-input" type="checkbox" id="checkAll">
                                    </th>
                                    <th>Tgl Muat</th>
                                    <th>Tgl Bongkar</th>
                                    <th>Lokasi Tujuan</th>
                                    <th>Kuari Asal</th>
                                    <th>Plat Nomor</th>
                                    <th class="text-end">Volume</th>
                                    <th class="text-end">Harga (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($trips as $trip)
                                    <!-- Logika: Jika Trip punya invoice_id, beri highlight kuning sbg tanda ini Trip Lama/Asli bawaannya -->
                                    <tr class="{{ in_array($trip->id, $checkedTripIds) ? 'table-warning' : '' }}">
                                        <td class="text-center">
                                            <input class="form-check-input trip-checkbox"
                                                type="checkbox"
                                                name="trip_ids[]"
                                                value="{{ $trip->id }}"
                                                data-harga="{{ $trip->total_harga }}"
                                                data-kuari-id="{{ $trip->lokasi_kuari_id }}" 
                                                data-kuari-nama="{{ $trip->lokasiKuari->nama_lokasi ?? 'Tanpa Nama' }}" 
                                                data-material="{{ $trip->harga_material }}"
                                                {{ in_array($trip->id, $checkedTripIds) ? 'checked' : '' }}>
                                        </td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($trip->tanggal_muat)->format('d/m/Y') }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($trip->tanggal_bongkar)->format('d/m/Y') }}</td>
                                        <td>{{ $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? '-' }}</td>
                                        <td>{{ $trip->lokasiKuari->nama_lokasi ?? '-' }}</td>
                                        <td class="text-center fw-bold">{{ $trip->plat_nomor }}</td>
                                        <td class="text-end">{{ $trip->volume }} m³</td>
                                        <td class="text-end text-success fw-bold">{{ number_format($trip->total_harga, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3 bg-light p-3 border rounded">
                        <div class="fw-bold fs-5">KALKULASI REVISI TOTAL TAGIHAN :</div>
                        <div class="fw-bold fs-4 text-danger" id="realtimeTotal">Rp 0</div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-warning btn-lg px-4 fw-bold shadow-sm" id="btnUpdate" disabled>
                            <i class="bi bi-save me-1"></i> Simpan Revisi Tagihan
                        </button>
                    </div>
                </form>
            @endif
            
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Tarik data riwayat harga dari Controller ke dalam JavaScript
    const savedQuarryPrices = @json($savedQuarryPrices ?? []);

    $(document).ready(function() {
        var table = $('#tableTrips').DataTable({
            "pageLength": 50,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
            },
            "drawCallback": function(settings) {
                bindCheckboxEvents();
            }
        });

        const checkAll = document.getElementById('checkAll');
        const btnUpdate = document.getElementById('btnUpdate');
        
        const isPotongMaterial = $('#is_potong_material');
        const quarrySection = $('#quarry-override-section');
        const quarryList = $('#quarry-inputs-list');

        function updateTotal() {
            let totalKotor = 0;
            let checkedCount = 0;
            let selectedKuaris = {};

            table.$('.trip-checkbox').each(function() {
                if (this.checked) {
                    totalKotor += parseFloat(this.getAttribute('data-harga')) || 0;
                    checkedCount++;

                    let kuariId = this.getAttribute('data-kuari-id');
                    let kuariNama = this.getAttribute('data-kuari-nama');
                    let hargaMaterial = parseFloat(this.getAttribute('data-material')) || 0;

                    if(kuariId && kuariId !== "null" && kuariId !== "") {
                        if(!selectedKuaris[kuariId]) {
                            selectedKuaris[kuariId] = { nama: kuariNama, harga: hargaMaterial, count: 0 };
                        }
                        selectedKuaris[kuariId].count++;
                    }
                    
                    // Fitur Bawaan Lama: Highlight Row Edit
                    $(this).closest('tr').addClass('table-warning');
                } else {
                    $(this).closest('tr').removeClass('table-warning');
                }
            });

            if (isPotongMaterial.is(':checked') && checkedCount > 0) {
                quarrySection.slideDown();
                renderQuarryInputs(selectedKuaris);
            } else {
                quarrySection.slideUp();
            }

            calculateFinal(totalKotor);
            
            if(btnUpdate) btnUpdate.disabled = checkedCount === 0;
        }

        function renderQuarryInputs(selectedKuaris) {
            let html = '';
            $.each(selectedKuaris, function(id, data) {
                let existingInput = $(`input[name="quarry_prices[${id}]"]`);
                let val = data.harga; // Default
                
                // Gunakan DOM existing, ATAU data saved dari DB
                if(existingInput.length) {
                    val = existingInput.val();
                } else if (savedQuarryPrices[id] !== undefined) {
                    val = savedQuarryPrices[id];
                }

                html += `
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4 fw-bold">
                            ${data.nama} <span class="badge bg-secondary ms-2">${data.count} Rit</span>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="quarry_prices[${id}]" class="form-control quarry-price-input" value="${val}" data-count="${data.count}" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-4 text-end text-muted font-monospace small subtotal-potongan" id="subtotal-${id}">
                            Potong: Rp ${(val * data.count).toLocaleString('id-ID')}
                        </div>
                    </div>
                `;
            });
            quarryList.html(html);

            $('.quarry-price-input').off('input').on('input', function() {
                let id = $(this).attr('name').match(/\[(.*?)\]/)[1];
                let count = parseInt($(this).data('count'));
                let val = parseFloat($(this).val()) || 0;
                $(`#subtotal-${id}`).text('Potong: Rp ' + (val * count).toLocaleString('id-ID'));
                calculateFinal();
            });
        }

        function calculateFinal(totalKotorFallback = null) {
            let totalKotor = totalKotorFallback;
            if(totalKotor === null) {
                totalKotor = 0;
                table.$('.trip-checkbox:checked').each(function() {
                    totalKotor += parseFloat(this.getAttribute('data-harga')) || 0;
                });
            }

            let totalPotongan = 0;
            if (isPotongMaterial.is(':checked')) {
                $('.quarry-price-input').each(function() {
                    let val = parseFloat($(this).val()) || 0;
                    let count = parseInt($(this).data('count'));
                    totalPotongan += (val * count);
                });
            }

            $('#totalPotonganDisplay').text('Rp ' + totalPotongan.toLocaleString('id-ID'));
            let grandTotal = totalKotor - totalPotongan;
            
            let formatHtml = (isPotongMaterial.is(':checked') && totalPotongan > 0) 
                ? `<div class="d-flex flex-column text-end"><span class="fs-6 text-muted"><del>Kotor: Rp ${totalKotor.toLocaleString('id-ID')}</del></span><span class="text-danger fw-bold">Bersih: Rp ${grandTotal.toLocaleString('id-ID')}</span></div>`
                : `Rp ${grandTotal.toLocaleString('id-ID')}`;

            $('#realtimeTotal').html(formatHtml);
        }

        function bindCheckboxEvents() {
            $('.trip-checkbox').off('change').on('change', function() {
                let totalCheckboxes = table.$('.trip-checkbox').length;
                let checkedCheckboxes = table.$('.trip-checkbox:checked').length;
                if(checkAll) checkAll.checked = (totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
                updateTotal();
            });
        }

        if (checkAll) {
            $(checkAll).on('change', function() {
                let isChecked = this.checked;
                table.$('.trip-checkbox').each(function() {
                    $(this).prop('checked', isChecked);
                });
                updateTotal();
            });

            // Cek status checkAll di awal render
            let totalCheckboxesInit = table.$('.trip-checkbox').length;
            let checkedCheckboxesInit = table.$('.trip-checkbox:checked').length;
            checkAll.checked = (totalCheckboxesInit > 0 && totalCheckboxesInit === checkedCheckboxesInit);
        }

        isPotongMaterial.on('change', updateTotal);
        bindCheckboxEvents();
        
        // Panggil kalkulasi saat pertama kali load agar hitungan akurat
        updateTotal();
    });
</script>
@endpush

@endsection
