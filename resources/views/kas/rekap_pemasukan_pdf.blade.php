@extends('layouts.app')

@section('content')
<div class="container pb-5" id="reportContainer">
    <div class="row align-items-center mb-4 no-print">
        <div class="col-auto">
            <a href="{{ route('kas.index') }}" class="btn btn-outline-secondary shadow-sm rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
        </div>
        <div class="col text-end">
            <button onclick="window.print()" class="btn btn-primary shadow-sm rounded-pill px-4">
                <i class="bi bi-printer-fill me-2"></i> Cetak Dokumen (A4)
            </button>
        </div>
    </div>

    <div class="card shadow border-0 mx-auto print-document" style="max-width: 950px; border-radius: 12px;">
        <div class="card-body p-md-5">
            
            <div class="d-flex justify-content-between align-items-end border-bottom pb-4 mb-5 border-2 print-header">
                <div>
                    <p class="text-uppercase tracking-wider text-muted mb-1 fw-bold fs-7">Laporan Rekapitulasi</p>
                    <h2 class="fw-bolder text-dark mb-0">{{ $headerName }}</h2>
                </div>
                <div class="text-end bg-light p-3 rounded border">
                    <p class="text-muted mb-1 fs-7">Periode Laporan</p>
                    <h6 class="fw-bold mb-0 text-dark">
                        {{ $request->start_date ?? 'Awal' }} <span class="text-muted mx-1">s/d</span> {{ $request->end_date ?? 'Akhir' }}
                    </h6>
                </div>
            </div>

            @foreach($ringkasan as $proyekId => $data)
            <div class="mb-5 project-section">
                
                <div class="d-flex align-items-center mb-4 avoid-break-after">
                    <div class="bg-primary text-white rounded p-2 me-3 shadow-sm">
                        <i class="bi bi-building fs-4"></i>
                    </div>
                    <h4 class="fw-bolder text-dark mb-0">Proyek: {{ $data['proyek']->nama_proyek }}</h4>
                </div>

                <div class="row mb-4 g-3 avoid-break-inside">
                    <div class="col-md-4">
                        <div class="border rounded p-3 bg-light h-100 print-box">
                            <span class="text-muted fs-7 text-uppercase fw-bold">Total Tagihan</span><br>
                            <strong class="fs-4 text-dark">Rp {{ number_format($data['total_tagihan'], 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3 bg-success-subtle h-100 print-box text-success border-success-subtle">
                            <span class="fs-7 text-uppercase fw-bold">Telah Dibayar</span><br>
                            <strong class="fs-4">Rp {{ number_format($data['total_dibayar'], 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3 bg-danger-subtle h-100 print-box text-danger border-danger-subtle">
                            <span class="fs-7 text-uppercase fw-bold">Sisa Piutang</span><br>
                            <strong class="fs-4">Rp {{ number_format($data['sisa_tagihan'], 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>

                <h6 class="text-secondary fw-bold text-uppercase mb-3 mt-4 avoid-break-after">
                    <i class="bi bi-receipt me-2"></i> Rincian Tagihan Invoice
                </h6>
                <div class="table-responsive">
                    <table class="table table-bordered border-secondary-subtle">
                        <thead class="table-light print-table-header">
                            <tr>
                                <th width="15%" class="text-center align-middle">Tanggal</th>
                                <th class="align-middle">No. Invoice</th>
                                <th width="20%" class="text-center align-middle">Status</th>
                                <th width="25%" class="text-end align-middle">Total Tagihan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data['invoices'] as $inv)
                            <tr>
                                <td class="text-center align-middle">{{ \Carbon\Carbon::parse($inv->tanggal_invoice)->format('d-m-Y') }}</td>
                                <td class="align-middle fw-medium">{{ $inv->nama_invoice }}</td>
                                <td class="text-center align-middle">
                                    @if($inv->status == 'lunas')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($inv->status == 'sebagian')
                                        <span class="badge bg-warning text-dark">Sebagian</span>
                                    @else
                                        <span class="badge bg-danger">Belum Dibayar</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold align-middle">Rp {{ number_format($inv->total_harga, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted fst-italic py-3">Belum ada invoice diterbitkan</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="table-light print-table-footer avoid-break-inside">
                                <td colspan="3" class="text-end fw-bold text-uppercase align-middle">Total Tagihan Invoice:</td>
                                <td class="text-end fw-bolder text-dark fs-6 align-middle print-exact-color">Rp {{ number_format($data['total_tagihan'], 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <h6 class="text-success fw-bold text-uppercase mb-3 mt-4 avoid-break-after">
                    <i class="bi bi-box-arrow-in-down me-2"></i> Riwayat Pembayaran Masuk
                </h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered border-secondary-subtle">
                        <thead class="table-light print-table-header">
                            <tr>
                                <th width="15%" class="text-center align-middle">Tanggal</th>
                                <th class="align-middle">Keterangan</th>
                                <th width="25%" class="text-end align-middle">Nominal Masuk</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data['riwayat'] as $kas)
                            <tr>
                                <td class="text-center align-middle">{{ \Carbon\Carbon::parse($kas->tanggal)->format('d-m-Y') }}</td>
                                <td class="align-middle">{{ $kas->keterangan }}</td>
                                <td class="text-end fw-bold text-success align-middle">Rp {{ number_format($kas->nominal, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted fst-italic py-3">Belum ada pembayaran masuk</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="table-light print-table-footer avoid-break-inside">
                                <td colspan="2" class="text-end fw-bold text-uppercase align-middle">Total Pembayaran Masuk:</td>
                                <td class="text-end fw-bolder text-success fs-6 align-middle print-exact-color">Rp {{ number_format($data['total_dibayar'], 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
            </div>
            @endforeach

            @if($kasLainnya->count() > 0)
            <div class="mb-5 pt-4 border-top border-2 avoid-break-inside">
                
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-secondary text-white rounded p-2 me-3 shadow-sm">
                        <i class="bi bi-wallet2 fs-4"></i>
                    </div>
                    <h4 class="fw-bolder text-dark mb-0">Pemasukan Lain-Lain</h4>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered border-secondary-subtle">
                        <thead class="table-light print-table-header">
                            <tr>
                                <th width="15%" class="text-center align-middle">Tanggal</th>
                                <th class="align-middle">Keterangan</th>
                                <th width="25%" class="text-end align-middle">Nominal Masuk</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kasLainnya as $kas)
                            <tr>
                                <td class="text-center align-middle">{{ \Carbon\Carbon::parse($kas->tanggal)->format('d-m-Y') }}</td>
                                <td class="align-middle">{{ $kas->keterangan }}</td>
                                <td class="text-end fw-bold align-middle">Rp {{ number_format($kas->nominal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light print-table-footer avoid-break-inside">
                                <td colspan="2" class="text-end fw-bold text-uppercase align-middle">Total Pemasukan Lain:</td>
                                <td class="text-end fw-bolder text-success fs-6 align-middle print-exact-color">Rp {{ number_format($kasLainnya->sum('nominal'), 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            @endif

            <div class="row mt-5 pt-5 no-screen print-only avoid-break-inside" style="page-break-inside: avoid; break-inside: avoid;">
                <div class="col-8"></div>
                <div class="col-4 text-center">
                    <p class="mb-5">Mengetahui,</p>
                    <br><br><br>
                    <p class="fw-bold text-decoration-underline mb-0">( ............................ )</p>
                    <p class="text-muted">Direktur</p>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* CSS Utility untuk Layar */
    .fs-7 { font-size: 0.85rem; }
    .tracking-wider { letter-spacing: 0.05em; }
    .print-only { display: none; }

    /* Aturan Kritis CSS Cetak (W3C Standard) */
    @media print {
        /* Mengatur Ukuran Kertas dan Margin Fisik */
        @page {
            size: A4 portrait;
            margin: 1.5cm;
        }

        /* Memaksa Browser mencetak warna latar & border */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Reset layout dasar halaman */
        body { 
            background-color: #ffffff !important; 
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Menyembunyikan elemen non-laporan */
        .no-print, .navbar, footer, .sidebar, aside { 
            display: none !important; 
        }

        /* Menampilkan elemen khusus cetak (Tanda tangan, dll) */
        .print-only { 
            display: flex !important; /* Diubah menjadi flex agar sejalan dengan grid row bootstrap */
        }
        .no-screen { 
            display: flex !important; 
        }

        /* Mereset styling Card agar terlihat seperti kertas dokumen */
        #reportContainer, .print-document { 
            width: 100% !important; 
            max-width: 100% !important;
            margin: 0 !important; 
            padding: 0 !important;
            box-shadow: none !important;
            border: none !important;
        }
        
        .card-body {
            padding: 0 !important;
        }

        /* Mencegah Halaman Terpotong Sembarangan (W3C CSS Fragmentation Module) */
        .avoid-break-inside {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        .avoid-break-after {
            page-break-after: avoid !important;
            break-after: avoid !important;
        }
        /* Mencegah setiap baris memotong isi di tengah-tengah font */
        tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        /* Menjaga styling warna badge status */
        .badge {
            border: 1px solid #dee2e6;
            color: #000 !important;
        }
        .bg-success { background-color: #d1e7dd !important; color: #0f5132 !important; border-color: #badbcc !important;}
        .bg-danger { background-color: #f8d7da !important; color: #842029 !important; border-color: #f5c2c7 !important;}
        .bg-warning { background-color: #fff3cd !important; color: #664d03 !important; border-color: #ffecb5 !important;}
    }
</style>
@endsection