@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Trip</h4>

    <form action="{{ route('trips.update', $trip->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-3">
                <div class="mb-3">
                    <label>Tanggal Muat</label>
                    <input type="date" name="tanggal_muat" class="form-control" value="{{ $trip->tanggal_muat }}" required>
                </div>
            </div>

            <div class="col-md-3">
                <div class="mb-3">
                    <label>Tanggal Bongkar</label>
                    <input type="date" name="tanggal_bongkar" class="form-control" value="{{ $trip->tanggal_bongkar }}" required>
                </div>
            </div>

            <div class="col-md-3">
                <div class="mb-3">
                    <label>Jenis Jasa</label>
                    <select name="jenis_jasa_id" class="form-control" required disabled>
                        <option value="{{ $trip->jenis_jasa_id }}">
                            {{ $trip->jenisJasa->nama_js }}
                        </option>
                    </select>
                    <input type="hidden" name="jenis_jasa_id" value="{{ $trip->jenis_jasa_id }}">
                </div>
            </div>

            <div class="col-md-3">
                <div class="mb-3">
                    <label>Proyek Lokasi</label>
                    <select name="proyek_lokasi_id" id="proyek_lokasi_id" class="form-control" required disabled>
                        <option value="{{ $trip->proyek_lokasi_id }}">
                            {{ $trip->proyekLokasi->proyek->nama_proyek }} - {{ $trip->proyekLokasi->lokasiProyek->nama_lokasi }}
                        </option>
                    </select>
                    <input type="hidden" name="proyek_lokasi_id" value="{{ $trip->proyek_lokasi_id }}">
                    <small class="text-muted">Proyek tidak dapat diubah setelah trip dibuat</small>
                </div>
            </div>

            
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label>Lokasi Kuari</label>
                    <select name="lokasi_kuari_id" id="lokasi_kuari_id" class="form-control" required disabled>
                        <option value="{{ $trip->lokasi_kuari_id }}">
                            {{ $trip->lokasiKuari->nama_lokasi }}
                        </option>
                    </select>
                    <input type="hidden" name="lokasi_kuari_id" value="{{ $trip->lokasi_kuari_id }}">
                    <small class="text-muted">Kuari tidak dapat diubah setelah trip dibuat</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label>Plat Nomor</label>
                    <input type="text" name="plat_nomor" class="form-control" value="{{ $trip->plat_nomor }}" required>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label>Volume (m³)</label>
                    <input type="number" step="0.01" name="volume" id="volume" class="form-control" value="{{ $trip->volume }}" required>
                </div>
            </div>
        </div>

        <div class="row bg-light p-3 rounded mb-3">
            <div class="col-md-4">
                <div class="mb-3">
                    <label>Harga Trip (Satuan)</label>
                    <input type="text" id="harga_trip" class="form-control" readonly value="{{ number_format($trip->harga_trip, 0, ',', '.') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label>Harga Material (Satuan)</label>
                    <input type="text" id="harga_material" class="form-control" readonly value="{{ number_format($trip->harga_material, 0, ',', '.') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label><strong>Estimasi Total</strong></label>
                    <input type="text" id="total_harga" class="form-control" style="font-weight: bold; color: blue;" readonly value="{{ number_format($trip->total_harga, 0, ',', '.') }}">
                    <small class="text-muted">Total otomatis direkalkulasi jika volume berubah</small>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Update Bukti DO</label>
                    <input type="file" name="bukti_do" id="bukti_do" class="form-control" accept="image/*" onchange="previewImage(this)">
                    <div class="form-text">Biarkan kosong jika tidak ingin mengubah foto. (JPG, PNG, atau WEBP).</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Preview / Foto Saat Ini</label>
                    <div class="d-block">
                        <img id="preview_do" 
                            src="{{ $trip->bukti_do ? asset('storage/'.$trip->bukti_do) : '#' }}" 
                            alt="Preview"
                            onclick="openModal(this.src)"
                            title="Klik untuk memperbesar"
                            style="max-width: 100%; max-height: 100px; display: {{ $trip->bukti_do ? 'block' : 'none' }}; border-radius: 8px; border: 1px solid #ddd; padding: 4px; cursor: zoom-in; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('trips.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<!-- Modal untuk View Gambar Penuh -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Detail Bukti DO</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" id="full_image_preview" class="img-fluid rounded" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

<script>
    // Ambil base harga dari database
    const baseHargaTrip = {{ $trip->harga_trip }};
    const baseHargaMaterial = {{ $trip->harga_material }};

    function updateHarga() {
        const volumeInput = document.getElementById('volume');
        const volume = parseFloat(volumeInput.value) || 0;

        // Hitung total: (Biasanya dalam logistik, yang dikalikan volume adalah Material atau Trip. Atau bisa dua-duanya. 
        // Asumsi di sini, volume dikali harga trip) - SESUAIKAN JIKA RUMUS BERBEDA
        const total = baseHargaTrip * volume;

        document.getElementById('total_harga').value = total.toLocaleString('id-ID');
    }

    document.getElementById('volume').addEventListener('input', updateHarga);

    function previewImage(input) {
        const preview = document.getElementById('preview_do');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block'; 
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    function openModal(src) {
        if (src && src !== window.location.href + "#") {
            document.getElementById('full_image_preview').src = src;
            var myModal = new bootstrap.Modal(document.getElementById('imageModal'));
            myModal.show();
        }
    }
</script>
@endsection