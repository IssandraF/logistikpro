@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Edit Transaksi Kas</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('kas.update', $ka->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Tanggal Transaksi</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ \Carbon\Carbon::parse($ka->tanggal)->format('Y-m-d') }}" required>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Jenis Transaksi</label>
                        <select name="jenis" id="jenis" class="form-control" required>
                            <option value="masuk" {{ $ka->jenis == 'masuk' ? 'selected' : '' }}>Kas Masuk (Penerimaan dr Proyek)</option>
                            <option value="keluar" {{ $ka->jenis == 'keluar' ? 'selected' : '' }}>Kas Keluar (Pembayaran ke Kuari)</option>
                        </select>
                    </div>
                </div>

                <div class="row" id="proyek_container" style="display: {{ $ka->jenis == 'masuk' ? 'block' : 'none' }};">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Sumber Dana (Proyek)</label>
                        <select name="proyek_id" id="proyek_id" class="form-control">
                            <option value="">-- Pilih Proyek --</option>
                            @foreach($proyeks as $p)
                                <option value="{{ $p->id }}" {{ $ka->proyek_id == $p->id ? 'selected' : '' }}>{{ $p->nama_proyek }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row" id="kuari_container" style="display: {{ $ka->jenis == 'keluar' ? 'block' : 'none' }};">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Tujuan Dana (Lokasi Kuari)</label>
                        <select name="lokasi_kuari_id" id="lokasi_kuari_id" class="form-control">
                            <option value="">-- Pilih Kuari --</option>
                            @foreach($kuaris as $k)
                                <option value="{{ $k->id }}" {{ $ka->lokasi_kuari_id == $k->id ? 'selected' : '' }}>{{ $k->nama_lokasi }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="alert alert-info" id="info_saldo_container" style="display: none;">
                    <i class="bi bi-info-circle-fill me-2"></i> <span id="info_saldo"></span>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nominal (Rp)</label>
                    <input type="number" name="nominal" class="form-control" value="{{ floor($ka->nominal) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan / Catatan</label>
                    <textarea name="keterangan" class="form-control" rows="3">{{ $ka->keterangan }}</textarea>
                </div>

                <div class="d-flex flex-column flex-md-row justify-content-end gap-2 mt-4">
                    <button type="submit" class="btn btn-warning w-100 w-md-auto">Update Transaksi</button>
                    <a href="{{ route('kas.index') }}" class="btn btn-secondary w-100 w-md-auto text-center">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleContainers(val) {
        const infoSaldo = document.getElementById('info_saldo_container');
        if(val === 'masuk') {
            document.getElementById('proyek_container').style.display = 'block';
            document.getElementById('kuari_container').style.display = 'none';
            document.getElementById('lokasi_kuari_id').value = '';
            
            // Check if there is an initial value for proyek to trigger the fetch
            const currentProyek = document.getElementById('proyek_id').value;
            if(currentProyek) triggerProyekFetch(currentProyek);
            
        } else if(val === 'keluar') {
            document.getElementById('proyek_container').style.display = 'none';
            document.getElementById('kuari_container').style.display = 'block';
            document.getElementById('proyek_id').value = '';
            
            // Check if there is an initial value to trigger the fetch
            const currentKuari = document.getElementById('lokasi_kuari_id').value;
            if(currentKuari) triggerKuariFetch(currentKuari);
            
        } else {
            document.getElementById('proyek_container').style.display = 'none';
            document.getElementById('kuari_container').style.display = 'none';
            infoSaldo.style.display = 'none';
        }
    }

    function triggerProyekFetch(id) {
        if(!id) return;
        fetch(`/api/sisa-tagihan-proyek/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('info_saldo_container').style.display = 'block';
            document.getElementById('info_saldo').innerHTML = `
                Sisa Tagihan Proyek Saat Ini (Piutang): <strong>Rp ${Number(data.sisa_tagihan).toLocaleString('id-ID')}</strong> <br>
                <small>Total Tagihan: Rp ${Number(data.total_tagihan).toLocaleString('id-ID')} | Sudah Dibayar: Rp ${Number(data.total_dibayar).toLocaleString('id-ID')}</small>
            `;
        });
    }

    function triggerKuariFetch(id) {
        if(!id) return;
        fetch(`/api/sisa-hutang-kuari/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('info_saldo_container').style.display = 'block';
            document.getElementById('info_saldo').innerHTML = `
                Sisa Hutang Ke Kuari Saat Ini: <strong>Rp ${Number(data.sisa_hutang).toLocaleString('id-ID')}</strong> <br>
                <small>Total Hutang: Rp ${Number(data.total_hutang).toLocaleString('id-ID')} | Sudah Dibayar: Rp ${Number(data.total_dibayar).toLocaleString('id-ID')}</small>
            `;
        });
    }

    document.getElementById('jenis').addEventListener('change', function() {
        document.getElementById('info_saldo_container').style.display = 'none';
        toggleContainers(this.value);
    });

    document.getElementById('proyek_id').addEventListener('change', function() {
        triggerProyekFetch(this.value);
    });

    document.getElementById('lokasi_kuari_id').addEventListener('change', function() {
        triggerKuariFetch(this.value);
    });
    
    // Initialize on load to show current balance
    window.onload = function() {
        const initialJenis = document.getElementById('jenis').value;
        toggleContainers(initialJenis);
    }
</script>
@endpush
@endsection
