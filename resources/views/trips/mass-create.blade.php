@extends('layouts.app')

@section('content')

<div class="container">
    <h4>Mass Input Trip</h4>
    <form action="{{ route('trips.mass.store') }}" method="POST">
        @csrf

        <div class="row mb-3">
            <div class="col-12 col-md-4 mb-3 mb-md-0">
                <label>Tanggal Muat</label>
                <input type="date" name="tanggal_muat" class="form-control" required>
            </div>
            <div class="col-12 col-md-4 mb-3 mb-md-0">
                <label>Tanggal Bongkar</label>
                <input type="date" name="tanggal_bongkar" class="form-control" required>
            </div>
            <div class="col-12 col-md-4 mb-3 mb-md-0">
                <label>Jenis Jasa</label>
                <select name="jenis_jasa_id" id="jenis_jasa_id" class="form-control" required>
                    <option value="">-- pilih --</option>
                    @foreach($jasa as $j)
                    <option value="{{ $j->id }}">
                        {{ $j->nama_js }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12 col-md-6 mb-3 mb-md-0">
                <label>Proyek Lokasi</label>
                <select name="proyek_lokasi_id" id="proyek_lokasi_id" class="form-control" required>
                    <option value="">-- pilih --</option>
                    @foreach($proyekLokasis as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->proyek->nama_proyek }} - {{ $item->lokasiProyek->nama_lokasi }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-6 mb-3 mb-md-0">
                <label>Lokasi Kuari</label>
                <select name="lokasi_kuari_id" class="form-control" required>
                    <option value="">-- pilih --</option>
                    @foreach($kuaris as $k)
                    <option value="{{ $k->id }}">
                        {{ $k->nama_lokasi }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered" id="tripTable">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="40%">Plat Nomor</th>
                        <th class="text-center" width="40%">Volume</th>
                        <th class="text-center" width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <input type="text" name="plat_nomor[]" class="form-control" required>
                        </td>
                        <td>
                            <input type="number" step="0.01" name="volume[]" class="form-control" required>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger removeRow w-100"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <button type="button" class="btn btn-outline-primary w-100 w-md-auto mb-3" id="addRow">
            <i class="bi bi-plus-circle"></i> Tambah Baris
        </button>

        <div class="d-flex flex-column flex-md-row gap-2">
            <button type="submit" class="btn btn-success flex-grow-1 flex-md-grow-0">
                <i class="bi bi-save"></i> Simpan Semua Trip
            </button>
            <a href="{{ route('trips.index') }}" class="btn btn-secondary flex-grow-1 flex-md-grow-0 text-center">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

    </form>

</div>

<script>
    document.getElementById('addRow').addEventListener('click', function(){
    let table = document.querySelector('#tripTable tbody');
    let row = `<tr>
                    <td>
                        <input type="text" name="plat_nomor[]" class="form-control" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" name="volume[]" class="form-control" required>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger removeRow w-100"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>`;
    table.insertAdjacentHTML('beforeend',row);});
    document.addEventListener('click', function(e){
        if(e.target.classList.contains('removeRow')){e.target.closest('tr').remove();}
        });

    document.getElementById('jenis_jasa_id').addEventListener('change', function() {
        const jenisJasaId = this.value;
        const proyekLokasiSelect = document.getElementById('proyek_lokasi_id');
        // Reset the dropdown
        proyekLokasiSelect.innerHTML = '<option value="">-- pilih --</option>';
        if(jenisJasaId) {
            fetch(`/api/proyek-lokasis?jenis_jasa_id=${jenisJasaId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.id;
                        // Format: Proyek Name - Lokasi Name
                        option.textContent = `${item.proyek.nama_proyek} - ${item.lokasi_proyek.nama_lokasi}`;
                        proyekLokasiSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error fetching proyek_lokasis:', error));
        }
    });
</script>

@endsection
