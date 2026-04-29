@extends('layouts.app')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-auto">
        <a href="{{ route('slip-pembayarans.show', $slip->id) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Slip Tagihan
        </a>
    </div>
    <div class="col">
        <h2 class="mb-0">Proses Pencairan Vendor: {{ $slip->grupMobil->nama_grup }}</h2>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 text-center">
        <!-- Badge Status Sisa Kasbon Realtime -->
        @if($sisa_kasbon_sebelum > 0)
            <div class="alert alert-danger shadow-sm border-2 fw-bold">
                <i class="bi bi-exclamation-triangle"></i> Vendor ini memiliki Kas Bon (Hutang) yang belum lunas sebesar: Rp {{ number_format($sisa_kasbon_sebelum, 0, ',', '.') }}
            </div>
        @elseif($sisa_kasbon_sebelum < 0)
            <div class="alert alert-success shadow-sm border-2 fw-bold">
                <i class="bi bi-info-circle"></i> Vendor ini memiliki Deposit (Tabungan Mengendap) sebesar: Rp {{ number_format(abs($sisa_kasbon_sebelum), 0, ',', '.') }}
            </div>
        @else
            <div class="alert alert-secondary shadow-sm fw-bold">
                Vendor ini tidak memiliki Hutang Kasbon maupun Deposit (Rp 0).
            </div>
        @endif
    </div>

    <div class="col-md-8">
        <div class="card shadow border-0 mt-3">
            <div class="card-header bg-success text-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-cash-stack"></i> Form Pembayaran / Pencairan (Kas Keluar)</h5>
            </div>
            
            <form action="{{ route('slip-pembayarans.bayar', $slip->id) }}" method="POST" id="formBayar">
                @csrf
                <div class="card-body bg-light p-4">
                    
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <span class="fs-5 text-muted">Tagihan Slip (Hak Vendor):</span>
                        <span class="fs-2 text-dark fw-bold">Rp {{ number_format($slip->total_bersih_dibayar, 0, ',', '.') }}</span>
                        <!-- Simpan raw tagihan utk kalkulasi script -->
                        <input type="hidden" id="tagihan_hak" value="{{ $slip->total_bersih_dibayar }}">
                        <input type="hidden" id="kasbon_awal" value="{{ $sisa_kasbon_sebelum }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fs-5 fw-bold text-success">Masukkan Nominal Pembayaran Diberikan (Tunai/Transfer)</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-success text-white fw-bold">Rp</span>
                            <!-- Pre-fill dengan hak vendor, tp bs diganti -->
                            <input type="text" id="nominal_mask" class="form-control text-end fw-bold" value="{{ number_format($slip->total_bersih_dibayar, 0, '', '') }}" autocomplete="off" placeholder="0">
                            <!-- Real value dikirim ke server -->
                            <input type="hidden" name="nominal_pembayaran" id="nominal_real" value="{{ $slip->total_bersih_dibayar }}">
                        </div>
                        <div class="form-text mt-2 text-secondary">
                            Coba ubah nominal pembayaran di atas. Lebih, kurang, atau pas dari Hak Vendor akan otomatis menyesuaikan Saldo Vendor (Kasbon).
                        </div>
                    </div>

                    <div class="card border-0 bg-white shadow-sm mt-4">
                        <div class="card-body" id="indikatorPanel">
                            <h6 class="text-muted fw-bold mb-3 border-bottom pb-2">Pratinjau Efek Transaksi</h6>
                            
                            <table class="table table-borderless table-sm mb-0">
                                <tr>
                                    <td>Status Pembayaran</td>
                                    <td class="text-end" id="statusTeks">Pas (Sesuai Tagihan)</td>
                                </tr>
                                <tr>
                                    <td>Selisih Uang (Hak - Bayar)</td>
                                    <td class="text-end fw-bold" id="selisihTeks">Rp 0</td>
                                </tr>
                                <tr class="border-top">
                                    <td class="pt-2 fw-bold text-dark">Sisa Saldo Kasbon Menjadi<br><small class="fw-normal text-muted" id="mutasiInfo">Tidak terpengaruh</small></td>
                                    <td class="text-end fw-bold fs-4 pt-2" id="sisaAkhirTeks">Rp {{ number_format($sisa_kasbon_sebelum, 0, ',', '.') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white text-end py-3">
                    <button type="submit" class="btn btn-success btn-lg px-5 fw-bold" onclick="return confirm('Proses Pencairan Kas ini? Jurnal Kas dan Mutasi Kasbon akan tercatat.')">
                        <i class="bi bi-check-circle"></i> Eksekusi Pembayaran
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const formatRupiah = (angka) => {
            return new Intl.NumberFormat('id-ID').format(angka);
        };

        const maskInput = document.getElementById('nominal_mask');
        const realInput = document.getElementById('nominal_real');
        const tagihanRaw = parseFloat(document.getElementById('tagihan_hak').value);
        const kasbonAwalRaw = parseFloat(document.getElementById('kasbon_awal').value);

        const statusTeks = document.getElementById('statusTeks');
        const selisihTeks = document.getElementById('selisihTeks');
        const mutasiInfo = document.getElementById('mutasiInfo');
        const sisaAkhirTeks = document.getElementById('sisaAkhirTeks');
        
        // Initial format 
        if(maskInput.value) {
            maskInput.value = formatRupiah(maskInput.value);
        }

        function calculateEfek() {
            let bayar = parseFloat(realInput.value) || 0;
            let selisih = tagihanRaw - bayar; // Positive: Bayar Kurang. Negative: Bayar Lebih.
            
            selisihTeks.textContent = 'Rp ' + formatRupiah(Math.abs(selisih));
            
            let saldoAkhir = kasbonAwalRaw; 

            if(selisih === 0) {
                statusTeks.innerHTML = '<span class="badge bg-secondary">Pas Menyelesaikan Tagihan</span>';
                selisihTeks.className = "text-end fw-bold text-secondary";
                mutasiInfo.textContent = "Hutang/Tabungan tidak bertambah atau berkurang.";
            } else if(selisih > 0) {
                // Bayar Kurang (Perusahaan menahan Uang Vendor, jd ngurangi kasbon/nambah deposit vendor)
                statusTeks.innerHTML = '<span class="badge bg-info">Uang Ditahan Perusahaan (Potong Kasbon)</span>';
                selisihTeks.className = "text-end fw-bold text-info";
                saldoAkhir = kasbonAwalRaw - Math.abs(selisih);
                
                if(kasbonAwalRaw > 0) {
                    mutasiInfo.textContent = "Memotong Hutang Vendor ke Perusahaan.";
                } else {
                    mutasiInfo.textContent = "Menambah Tabungan/Deposit Vendor di Perusahaan.";
                }
            } else {
                // Bayar Lebih (Perusahaan kasih Uang Extra ke Vendor, jd Vendor Nombok Kasbon/menipiskan depositnya)
                statusTeks.innerHTML = '<span class="badge bg-danger">Kelebihan Uang (Pinjaman Tambahan)</span>';
                selisihTeks.className = "text-end fw-bold text-danger";
                saldoAkhir = kasbonAwalRaw + Math.abs(selisih);
                
                if(kasbonAwalRaw >= 0) {
                    mutasiInfo.textContent = "Mencetak Pinjaman (Kas Bon Baru) untuk Vendor.";
                } else {
                    mutasiInfo.textContent = "Mengurangi Saldo Deposit Vendor.";
                }
            }

            sisaAkhirTeks.textContent = (saldoAkhir < 0 ? '- ' : '') + 'Rp ' + formatRupiah(Math.abs(saldoAkhir));
            // Warna text saldo akhir : Merah kl utang (positif doang), hijau kl deposit (negatif)
            if(saldoAkhir > 0) {
                sisaAkhirTeks.className = "text-end fw-bold fs-4 pt-2 text-danger";
            } else if (saldoAkhir < 0) {
                sisaAkhirTeks.className = "text-end fw-bold fs-4 pt-2 text-success";
            } else {
                sisaAkhirTeks.className = "text-end fw-bold fs-4 pt-2 text-dark";
            }

        }

        maskInput.addEventListener('keyup', function(e) {
            let valStr = this.value.replace(/[^,\d]/g, '').toString();
            this.value = formatRupiah(valStr);
            realInput.value = valStr;
            calculateEfek();
        });

        calculateEfek();
        
        document.getElementById('formBayar').addEventListener('submit', function() {
            // Unmask sebelum submit kalau mau lebih aman, tapi kita udh pake hidden input
        });
    });
</script>
@endpush
@endsection
