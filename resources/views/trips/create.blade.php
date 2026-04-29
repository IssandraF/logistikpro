@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Tambah Trip</h4>

    <form action="{{ route('trips.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-3">
                <div class="mb-3">
                    <label>Tanggal Muat</label>
                    <input type="date" name="tanggal_muat" class="form-control" required>
                </div>
            </div>

            <div class="col-md-3">
                <div class="mb-3">
                    <label>Tanggal Bongkar</label>
                    <input type="date" name="tanggal_bongkar" class="form-control" required>
                </div>
            </div>

            <div class="col-md-3">
                <div class="mb-3">
                    <label>Jenis Jasa</label>
                    <select name="jenis_jasa_id" id="jenis_jasa_id" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach($jasa as $j)
                            <option value="{{ $j->id }}">{{ $j->nama_js }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-3">
                <div class="mb-3">
                    <label>Proyek Lokasi</label>
                    <select name="proyek_lokasi_id" id="proyek_lokasi_id" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach($proyekLokasis as $item)
                            <option value="{{ $item->id }}" data-harga="{{ $item->harga_trip_default }}">
                                {{ $item->proyek->nama_proyek }} - {{ $item->lokasiProyek->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
             <div class="col-md-4">
                <div class="mb-3">
                    <label>Lokasi Kuari</label>
                    <select name="lokasi_kuari_id" id="lokasi_kuari_id" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach($kuaris as $k)
                            <option value="{{ $k->id }}" data-harga="{{ $k->harga_material_default }}">
                                {{ $k->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label>Plat Nomor</label>
                    <input type="text" name="plat_nomor" class="form-control" required>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label>Volume (m³)</label>
                    <input type="number" step="0.01" name="volume" id="volume" class="form-control" required>
                </div>
            </div>
        </div>

        <div class="row bg-light p-3 rounded mb-3">
            <div class="col-md-4">
                <div class="mb-3">
                    <label>Harga Trip (Satuan)</label>
                    <input type="number" name="harga_trip" id="harga_trip" class="form-control" placeholder="0">
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label>Harga Material (Satuan)</label>
                    <input type="number" name="harga_material" id="harga_material" class="form-control" placeholder="0">
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label><strong>Estimasi Total</strong></label>
                    <input type="text" id="total_harga" class="form-control" style="font-weight: bold; color: blue;" readonly placeholder="0">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Bukti DO</label>
                    <input type="file" 
                        name="bukti_do" 
                        id="bukti_do" 
                        class="form-control" 
                        accept="image/*"
                        onchange="previewImage(this)">
                    <div class="form-text">Pilih file gambar (JPG, PNG, atau WEBP).</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Preview</label>
                    <div class="d-block">
                        <img id="preview_do" 
                            src="#" 
                            alt="Preview"
                            onclick="openModal(this.src)"
                            title="Klik untuk memperbesar"
                            style="max-width: 100%; max-height: 100px; display: none; border-radius: 8px; border: 1px solid #ddd; padding: 4px; cursor: zoom-in; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('trips.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script>
    function updateHargaFromSelect() {
        const proyek = document.getElementById('proyek_lokasi_id');
        const kuari = document.getElementById('lokasi_kuari_id');

        // Ambil data-harga dari option yang terpilih
        const hargaTrip = parseFloat(proyek.options[proyek.selectedIndex]?.dataset?.harga) || 0;
        const hargaMaterial = parseFloat(kuari.options[kuari.selectedIndex]?.dataset?.harga) || 0;

        // Tampilkan harga satuan (raw number karena input type="number")
        document.getElementById('harga_trip').value = hargaTrip;
        document.getElementById('harga_material').value = hargaMaterial;
        
        calculateTotal();
    }

    function calculateTotal() {
        const volumeInput = document.getElementById('volume');
        const hargaTripInput = document.getElementById('harga_trip');
        const hargaTrip = parseFloat(hargaTripInput.value) || 0;
        const volume = parseFloat(volumeInput.value) || 0;

        // Hitung total: Harga Trip * Volume
        const total = hargaTrip * volume;

        document.getElementById('total_harga').value = total.toLocaleString('id-ID');
    }

    // Pasang Event Listener
    document.getElementById('proyek_lokasi_id').addEventListener('change', updateHargaFromSelect);
    document.getElementById('lokasi_kuari_id').addEventListener('change', updateHargaFromSelect);
    document.getElementById('volume').addEventListener('input', calculateTotal);
    document.getElementById('harga_trip').addEventListener('input', calculateTotal);

    document.getElementById('jenis_jasa_id').addEventListener('change', function() {
        const jenisJasaId = this.value;
        const proyekLokasiSelect = document.getElementById('proyek_lokasi_id');
        
        // Reset the dropdown
        proyekLokasiSelect.innerHTML = '<option value="">-- pilih --</option>';
        updateHargaFromSelect(); // Reset harga since the selection is reset

        
        if(jenisJasaId) {
            fetch(`/api/proyek-lokasis?jenis_jasa_id=${jenisJasaId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.id;
                        option.dataset.harga = item.harga_trip_default;
                        // Format: Proyek Name - Lokasi Name
                        option.textContent = `${item.proyek.nama_proyek} - ${item.lokasi_proyek.nama_lokasi}`;
                        proyekLokasiSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error fetching proyek_lokasis:', error));
        }
    });

    function previewImage(input) {
        const preview = document.getElementById('preview_do');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block'; // Tampilkan gambar setelah load
            }

            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = "";
            preview.style.display = 'none'; // Sembunyikan jika tidak ada file
        }
    }
    function openModal(src) {
            if (src && src !== window.location.href + "#") {
                // Masukkan sumber gambar ke dalam img di dalam modal
                document.getElementById('full_image_preview').src = src;
                
                // Tampilkan modal menggunakan Bootstrap API
                var myModal = new bootstrap.Modal(document.getElementById('imageModal'));
                myModal.show();
            }
        }
    
</script>
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-h5" id="imageModalLabel">Detail Bukti DO</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" id="full_image_preview" class="img-fluid rounded" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>
@endsection