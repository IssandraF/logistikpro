@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Edit Massal Trip</h4>
    </div>

    <form action="{{ route('trips.mass.update') }}" method="POST">
        @csrf
        @method('PUT')
        <!-- ID Trip yang Diupdate -->
        <input type="hidden" name="trip_ids" value="{{ implode(',', $trips->pluck('id')->toArray()) }}">

        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark fw-bold">
                        <i class="bi bi-gear-fill me-2"></i> Pilihan Edit Massal
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">Centang kotak di sisi kiri untuk memunculkan form edit, lalu isi dengan nilai baru. Nilai ini akan diterapkan ke semua trip yang Anda pilih di bawah.</p>
                        
                        <div class="row gx-4 gy-3">
                            <!-- Edit Proyek Lokasi -->
                            <div class="col-md-3">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="toggle_proyek_lokasi" name="update_proyek_lokasi" value="1">
                                    <label class="form-check-label fw-bold" for="toggle_proyek_lokasi">Ubah Proyek Lokasi</label>
                                </div>
                                <select name="proyek_lokasi_id" id="proyek_lokasi_id" class="form-select" disabled>
                                    <option value="">-- Pilih Proyek Lokasi --</option>
                                    @foreach($proyekLokasis as $pl)
                                        <option value="{{ $pl->id }}">{{ $pl->proyek->nama_proyek }} - {{ $pl->lokasiProyek->nama_lokasi }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Edit Kuari -->
                            <div class="col-md-3">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="toggle_kuari" name="update_kuari" value="1">
                                    <label class="form-check-label fw-bold" for="toggle_kuari">Ubah Lokasi Kuari</label>
                                </div>
                                <select name="lokasi_kuari_id" id="lokasi_kuari_id" class="form-select" disabled>
                                    <option value="">-- Pilih Kuari Baru --</option>
                                    @foreach($kuaris as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama_lokasi }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Edit Harga Trip -->
                            <div class="col-md-3">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="toggle_harga_trip" name="update_harga_trip" value="1">
                                    <label class="form-check-label fw-bold" for="toggle_harga_trip">Ubah Harga Trip</label>
                                </div>
                                <input type="number" name="harga_trip" id="harga_trip" class="form-control" placeholder="Isi Harga Trip Baru" disabled>
                            </div>

                            <!-- Edit Harga Material -->
                            <div class="col-md-3">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="toggle_harga_material" name="update_harga_material" value="1">
                                    <label class="form-check-label fw-bold" for="toggle_harga_material">Ubah Harga Material</label>
                                </div>
                                <input type="number" name="harga_material" id="harga_material" class="form-control" placeholder="Isi Harga Material Baru" disabled>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer d-flex justify-content-end bg-light">
                        <a href="{{ route('trips.index') }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-success fw-bold" onclick="return confirm('Apakah Anda yakin ingin menerapkan perubahan massal ini pada {{ $trips->count() }} trip?')"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-light fw-bold">
                        Daftar Trip yang Akan Diedit ({{ $trips->count() }} Trip)
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">Tgl Muat</th>
                                        <th class="text-center">Proyek / Lokasi</th>
                                        <th class="text-center">Kuari Saat Ini</th>
                                        <th class="text-center">Plat Nomor</th>
                                        <th class="text-center">Volume</th>
                                        <th class="text-center">Harga Trip</th>
                                        <th class="text-center">Total Estimasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($trips as $trip)
                                    <tr>
                                        <td class="text-center">{{ $trip->tanggal_muat }}</td>
                                        <td class="text-center">{{ $trip->proyekLokasi->proyek->nama_proyek }}<br><small>{{ $trip->proyekLokasi->lokasiProyek->nama_lokasi }}</small></td>
                                        <td class="text-center">{{ $trip->lokasiKuari->nama_lokasi ?? '-' }}</td>
                                        <td class="text-center">{{ $trip->plat_nomor }}</td>
                                        <td class="text-center">{{ $trip->volume }}</td>
                                        <td class="text-center">Rp {{ number_format($trip->harga_trip) }}</td>
                                        <td class="text-center">Rp {{ number_format($trip->total_harga) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Toggle Proyek Lokasi
        const tProyekLokasi = document.getElementById('toggle_proyek_lokasi');
        const inputProyekLokasi = document.getElementById('proyek_lokasi_id');
        tProyekLokasi.addEventListener('change', function() {
            inputProyekLokasi.disabled = !this.checked;
            if(!this.checked) inputProyekLokasi.value = '';
        });

        // Toggle Kuari
        const tKuari = document.getElementById('toggle_kuari');
        const inputKuari = document.getElementById('lokasi_kuari_id');
        tKuari.addEventListener('change', function() {
            inputKuari.disabled = !this.checked;
            if(!this.checked) inputKuari.value = '';
        });

        // Toggle Harga Trip
        const tHargaTrip = document.getElementById('toggle_harga_trip');
        const inputHargaTrip = document.getElementById('harga_trip');
        tHargaTrip.addEventListener('change', function() {
            inputHargaTrip.disabled = !this.checked;
            if(!this.checked) inputHargaTrip.value = '';
        });

        // Toggle Harga Material
        const tHargaMat = document.getElementById('toggle_harga_material');
        const inputHargaMat = document.getElementById('harga_material');
        tHargaMat.addEventListener('change', function() {
            inputHargaMat.disabled = !this.checked;
            if(!this.checked) inputHargaMat.value = '';
        });
    });
</script>
@endsection
