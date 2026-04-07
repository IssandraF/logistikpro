@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Transaksi Kas</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('kas.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Tanggal Transaksi</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Jenis Transaksi</label>
                        <select name="jenis" id="jenis" class="form-control" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="masuk">Kas Masuk (Penerimaan dr Proyek)</option>
                            <option value="keluar">Kas Keluar (Pembayaran ke Kuari)</option>
                        </select>
                    </div>
                </div>

                <div class="row" id="proyek_container" style="display: none;">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Sumber Dana (Proyek)</label>
                        <select name="proyek_id" id="proyek_id" class="form-control">
                            <option value="">-- Pilih Proyek --</option>
                            @foreach($proyeks as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_proyek }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row" id="kuari_container" style="display: none;">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Tujuan Dana (Lokasi Kuari)</label>
                        <select name="lokasi_kuari_id" id="lokasi_kuari_id" class="form-control">
                            <option value="">-- Pilih Kuari --</option>
                            @foreach($kuaris as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_lokasi }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="alert alert-info" id="info_saldo_container" style="display: none;">
                    <i class="bi bi-info-circle-fill me-2"></i> <span id="info_saldo"></span>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nominal (Rp)</label>
                    <input type="number" name="nominal" class="form-control" placeholder="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan / Catatan</label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Pembayaran invoice tagihan minggu pertama"></textarea>
                </div>

                <div class="d-flex flex-column flex-md-row justify-content-end gap-2 mt-4">
                    <button type="submit" class="btn btn-primary w-100 w-md-auto">Simpan Transaksi</button>
                    <a href="{{ route('kas.index') }}" class="btn btn-secondary w-100 w-md-auto text-center">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('jenis').addEventListener('change', function() {
        const val = this.value;
        const infoSaldo = document.getElementById('info_saldo_container');
        
        if(val === 'masuk') {
            document.getElementById('proyek_container').style.display = 'block';
            document.getElementById('kuari_container').style.display = 'none';
            document.getElementById('lokasi_kuari_id').value = '';
        } else if(val === 'keluar') {
            document.getElementById('proyek_container').style.display = 'none';
            document.getElementById('kuari_container').style.display = 'block';
            document.getElementById('proyek_id').value = '';
        } else {
            document.getElementById('proyek_container').style.display = 'none';
            document.getElementById('kuari_container').style.display = 'none';
        }
        infoSaldo.style.display = 'none';
    });

    document.getElementById('proyek_id').addEventListener('change', function() {
        const id = this.value;
        if(id) {
            fetch(`/api/sisa-tagihan-proyek/${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('info_saldo_container').style.display = 'block';
                document.getElementById('info_saldo').innerHTML = `
                    Sisa Tagihan Proyek (Piutang): <strong>Rp ${Number(data.sisa_tagihan).toLocaleString('id-ID')}</strong> <br>
                    <small>Total Tagihan: Rp ${Number(data.total_tagihan).toLocaleString('id-ID')} | Sudah Dibayar: Rp ${Number(data.total_dibayar).toLocaleString('id-ID')}</small>
                `;
            });
        }
    });

    document.getElementById('lokasi_kuari_id').addEventListener('change', function() {
        const id = this.value;
        if(id) {
            fetch(`/api/sisa-hutang-kuari/${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('info_saldo_container').style.display = 'block';
                document.getElementById('info_saldo').innerHTML = `
                    Sisa Hutang Ke Kuari: <strong>Rp ${Number(data.sisa_hutang).toLocaleString('id-ID')}</strong> <br>
                    <small>Total Hutang: Rp ${Number(data.total_hutang).toLocaleString('id-ID')} | Sudah Dibayar: Rp ${Number(data.total_dibayar).toLocaleString('id-ID')}</small>
                `;
            });
        }
    });
</script>
@endpush
@endsection
