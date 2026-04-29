@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <h4>Buat Invoice Baru</h4>
        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Card Filter -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">1. Filter Trip yang Siap Ditagihkan</div>
        <div class="card-body">
            <form method="GET" action="{{ route('invoices.create') }}">
                <div class="row align-items-end">
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Proyek Tujuan</label>
                        <select name="proyek" class="form-control" required>
                            <option value="">-- Pilih Proyek --</option>
                            @foreach($proyeks as $p)
                                <option value="{{ $p->id }}" {{ request('proyek') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_proyek }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Jenis Jasa</label>
                        <select name="jenis_jasa" class="form-control" required>
                            <option value="">-- Pilih Jasa --</option>
                            @foreach($jenisJasas as $j)
                                <option value="{{ $j->id }}" {{ request('jenis_jasa') == $j->id ? 'selected' : '' }}>
                                    {{ $j->nama_js }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted" style="font-size:11px;">(Wajib diisi agar UG/CBM terpisah)</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button type="submit" class="btn btn-primary w-100">Filter & Cari Trip</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tampilkan Tabel Jika Ada Data -->
    @if(request()->has('proyek') || request()->has('tanggal_awal') || request()->has('tanggal_akhir') || request()->has('jenis_jasa'))
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">2. Pilih Trip & Generate Invoice</div>
            <div class="card-body">
                
                @if($trips->isEmpty())
                    <div class="alert alert-info">Semua trip pada kriteria ini sudah pernah di-invoice atau belum ada trip logistik terbaru.</div>
                @else
                    <form method="POST" action="{{ route('invoices.store') }}" id="invoiceForm">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Perusahaan / Owner Penerbit Invoice <span class="text-danger">*</span></label>
                            <select name="owner_id" class="form-select @error('owner_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Perusahaan --</option>
                                @foreach($owners as $owner)
                                    <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                                        {{ mb_strtoupper($owner->nama) }} (Bank {{ $owner->nama_bank }})
                                    </option>
                                @endforeach
                            </select>
                            @error('owner_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Nama Penandatangan Invoice <span class="text-muted">(Opsional)</span></label>
                            <input type="text" name="nama_ttd" class="form-control @error('nama_ttd') is-invalid @enderror" value="{{ old('nama_ttd') }}" placeholder="Kosongkan jika menggunakan nama pemilik perusahaan bawaan">
                            @error('nama_ttd')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Ubah Tujuan Invoice (Kepada) <span class="text-muted">(Opsional)</span></label>
                            <input type="text" name="kepada_custom" class="form-control @error('kepada_custom') is-invalid @enderror" value="{{ old('kepada_custom') }}" placeholder="INI YANG DI UBAH (Kosongkan jika menggunakan nama proyek bawan)">
                            @error('kepada_custom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-secondary mb-4 border-1 border-secondary">
                            <div class="form-check form-switch fs-5 mb-2">
                                <input class="form-check-input" type="checkbox" id="is_potong_material" name="is_potong_material" value="1">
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
                                <thead class="table-dark">
                                    <tr>
                                        <th width="5%" class="text-center align-middle" data-orderable="false">
                                            <input class="form-check-input" type="checkbox" id="checkAll">
                                        </th>
                                    <th>Tgl Muat</th>
                                    <th>Tgl Bongkar</th>
                                    <th>Lokasi (Proyek - Kuari)</th>
                                    <th>Jenis Jasa</th>
                                    <th>Plat Nomor</th>
                                    <th class="text-end">Volume</th>
                                    <th class="text-end">Harga (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($trips as $trip)
                                    <tr>
                                        <td class="text-center">
                                            <input class="form-check-input trip-checkbox" type="checkbox" name="trip_ids[]" 
                                                value="{{ $trip->id }}" 
                                                data-harga="{{ $trip->total_harga }}" 
                                                data-kuari-id="{{ $trip->lokasi_kuari_id }}" 
                                                data-kuari-nama="{{ $trip->lokasiKuari->nama_lokasi ?? 'Tanpa Nama' }}" 
                                                data-material="{{ $trip->harga_material }}">
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($trip->tanggal_muat)->format('d/m/Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($trip->tanggal_bongkar)->format('d/m/Y') }}</td>
                                        <td>
                                            {{ $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? '-' }} <br>
                                            <small class="text-muted">Kuari: {{ $trip->lokasiKuari->nama_lokasi ?? '-' }}</small>
                                        </td>
                                        <td>{{ $trip->jenisJasa->nama_js ?? '-' }}</td>
                                        <td><span class="badge bg-secondary">{{ $trip->plat_nomor }}</span></td>
                                        <td class="text-end">{{ $trip->volume }} m³</td>
                                        <td class="text-end fw-bold">{{ number_format($trip->total_harga, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3 bg-light p-3 border rounded">
                            <div class="fw-bold fs-5">Total Tagihan Terpilih:</div>
                            <div class="fw-bold fs-4 text-primary" id="realtimeTotal">Rp 0</div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-success btn-lg px-4 shadow-sm" id="btnGenerate" disabled>
                                <i class="bi bi-file-earmark-check me-2"></i> Proses Generate Invoice
                            </button>
                        </div>
                    </form>
                @endif
                
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Inisialisasi DataTables (Tetap dipertahankan)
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

        // Elemen Bawaan Lama
        const checkAll = document.getElementById('checkAll');
        const btnGenerate = document.getElementById('btnGenerate');
        
        // Elemen Baru untuk Potong Material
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

                    // Ambil atribut material
                    let kuariId = this.getAttribute('data-kuari-id');
                    let kuariNama = this.getAttribute('data-kuari-nama');
                    let hargaMaterial = parseFloat(this.getAttribute('data-material')) || 0;

                    if(kuariId && kuariId !== "null" && kuariId !== "") {
                        if(!selectedKuaris[kuariId]) {
                            selectedKuaris[kuariId] = { nama: kuariNama, harga: hargaMaterial, count: 0 };
                        }
                        selectedKuaris[kuariId].count++;
                    }
                }
            });

            // Munculkan/Sembunyikan Form Material
            if (isPotongMaterial.is(':checked') && checkedCount > 0) {
                quarrySection.slideDown();
                renderQuarryInputs(selectedKuaris);
            } else {
                quarrySection.slideUp();
            }

            calculateFinal(totalKotor);
            
            if(btnGenerate) btnGenerate.disabled = checkedCount === 0;
        }

        function renderQuarryInputs(selectedKuaris) {
            let html = '';
            $.each(selectedKuaris, function(id, data) {
                let existingInput = $(`input[name="quarry_prices[${id}]"]`);
                let val = existingInput.length ? existingInput.val() : data.harga;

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
                ? `<div class="d-flex flex-column text-end"><span class="fs-6 text-muted"><del>Kotor: Rp ${totalKotor.toLocaleString('id-ID')}</del></span><span class="text-primary fw-bold">Bersih: Rp ${grandTotal.toLocaleString('id-ID')}</span></div>`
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
        }

        isPotongMaterial.on('change', updateTotal);
        bindCheckboxEvents();
    });
</script>
@endpush

@endsection
