@extends('layouts.app')

@section('content')
<div class="container pb-5">
    <div class="row align-items-center mb-4">
        <div class="col-auto">
            <a href="{{ route('slip-pembayarans.index') }}" class="btn btn-secondary shadow-sm">
                <i class="bi bi-arrow-left"></i> Daftar Slip
            </a>
        </div>
        <div class="col text-end">
            <button onclick="window.print()" class="btn btn-primary shadow-sm px-4">
                <i class="bi bi-printer"></i> Cetak A4
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-lg border-0 mx-auto" style="max-width: 900px;" id="printArea">
        <div class="card-body p-md-5">
            
            <!-- Kop / Header -->
            <!-- <div class="d-flex justify-content-between border-bottom pb-4 mb-4">
                <div>
                    <h2 class="fw-bold text-primary mb-1">PT. LOGISTIK PRO</h2>
                    <p class="text-muted mb-0">Jl. Raya Logistik No. 123, Kota Industri<br>Telp: (021) 1234567 | NPWP: 12.345.678.9-000</p>
                </div>
                <div class="text-end">
                    <h1 class="text-uppercase fw-bold" style="color: #2c3e50; letter-spacing: 2px;">SLIP PAYOUT</h1>
                    <span class="badge bg-success fs-6 px-3 py-2 mt-2"><i class="bi bi-check-circle me-1"></i> TELAH DIBAYARKAN</span>
                </div>
            </div> -->

            <!-- Detail Pihak -->
            <div class="row mb-4">
                <div class="col-7">
                    <p class="text-muted mb-1 text-uppercase small fw-bold" style="font-size: 0.85rem;">Dibayarkan Kepada:</p>
                    <h4 style="font-size: 1.5rem;" class="fw-bold mb-1 text-dark">{{ $slip->grupMobil->nama_grup }}</h4>
                    <p class="mb-0 text-secondary" style="font-size: 0.95rem;">
                        <i class="bi bi-person-badge me-1"></i> PIC (Ketua): {{ $slip->grupMobil->nama_pic ?? '-' }}<br>
                        <i class="bi bi-telephone me-1"></i> Telp: {{ $slip->grupMobil->no_hp ?? '-' }}
                    </p>
                </div>

                <div class="col-5">
                    <table class="table table-sm table-borderless m-0 p-0" style="width: 100%;">
                        <tbody>
                            <tr>
                                <td class="text-muted text-end align-middle px-1" style="width: 45%; white-space: nowrap;">
                                    No.Referensi
                                </td>
                                <td class="text-center align-middle px-0" style="width: 5%;">
                                    :
                                </td>
                                <td class="fw-bold text-dark text-start align-middle px-1" style="width: 50%; white-space: nowrap;">
                                    {{ $slip->nomor_slip }}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted text-end align-middle px-1" style="white-space: nowrap;">
                                    Tanggal Cetak
                                </td>
                                <td class="text-center align-middle px-0">
                                    :
                                </td>
                                <td class="fw-bold text-dark text-start align-middle px-1" style="white-space: nowrap;">
                                    {{ \Carbon\Carbon::parse($slip->tanggal)->translatedFormat('d F Y') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Rincian Trip -->
            <h6 class="text-primary fw-bold text-uppercase mb-3"><i class="bi bi-journal-text me-2"></i>Rincian Trip & Ritase</h6>
            <div class="table-responsive mb-4">
                <table class="table table-bordered border-secondary">
                    <thead class="bg-light text-center">
                        <tr class="align-middle">
                            <th width="5%">No</th>
                            <th width="45%">Rute & Titik Tujuan (Lokasi)</th>
                            <th width="15%">Total Vol</th>
                            <th width="15%">Tdk. Trip</th>
                            <th width="20%">Subtotal Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach($groupedTrips as $rute => $tripsRoute)
                        @php 
                            $volTotal = $tripsRoute->sum('volume');
                            // asumsi 1 rute harga bayar sama semua (karena waktu input digabung)
                            $hargaSatu = $tripsRoute->first()->harga_bayar;
                            $subtot = $volTotal * $hargaSatu;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $no++ }}</td>
                            <td class="fw-bold text-secondary">{{ $rute }}</td>
                            <td class="text-center">{{ $volTotal }} </td>
                            <td class="text-center">{{ $tripsRoute->count() }}x rit</td>
                            <td class="text-end fw-bold">Rp {{ number_format($subtot, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Kalkulasi Akhir -->
            <div class="row mb-5">
                <div class="col-md-7">
                    <div class="p-3 bg-light rounded h-100 border">
                        <h6 class="text-muted mb-2 text-uppercase fs-7 fw-bold">Terbilang (Rupiah):</h6>
                        <p class="fst-italic fs-5 text-dark mb-0 fw-semibold">"{{ $terbilang }}"</p>
                    </div>
                </div>
                <div class="col-md-5">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td class="text-muted fs-6">Total Nilai Trip</td>
                            <td class="text-end fw-bold fs-6">Rp {{ number_format($slip->total_trip_ongkos, 0, ',', '.') }}</td>
                        </tr>
                        @if($slip->potongan_material > 0)
                        <tr>
                            <td class="text-danger">Potongan Material (-)<br><small class="text-muted">Dipotong sesuai rute & trip</small></td>
                            <td class="text-end text-danger fw-bold align-bottom">Rp {{ number_format($slip->potongan_material, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                        <tr class="border-bottom border-danger">
                            <td class="text-danger">Potongan Hutang / Kas Bon (-)<br><small class="text-muted">Dibayarkan</small></td>
                            <td class="text-end text-danger fw-bold align-bottom">Rp {{ number_format($slip->potongan_kasbon, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted pt-2 pb-0">
                                Sisa Hutang / Kas Bon<br>
                                <small class="text-secondary" style="font-size: 0.75rem;">*Update per tanggal cetak ini</small>
                            </td>
                            <td class="text-end text-muted fw-bold align-bottom pt-2 pb-0">
                                Rp {{ number_format($sisa_kasbon, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-dark fs-5 fw-bold pt-3 col-6">TOTAL DIBAYARKAN</td>
                            <td class="text-end text-success fs-3 fw-bold pt-2 col-6 border-success" style="border-bottom: 4px double;">Rp {{ number_format($slip->total_bersih_dibayar, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Tanda Tangan -->
            <div class="row pt-5 mt-4 d-flex justify-content-end">
                <!-- <div class="col-4 text-center">
                    <p class="mb-5 text-muted">Dibuat Oleh,</p>
                    <br><br>
                    <h6 class="fw-bold mb-0 text-dark">Staff Keuangan / Admin</h6>
                    <small class="text-muted">PT. Logistik Pro</small>
                </div>
                <div class="col-4 text-center">
                    <p class="mb-5 text-muted">Disetujui Oleh,</p>
                    <br><br>
                    <h6 class="fw-bold mb-0 text-dark">Manajer Operasional</h6>
                    <small class="text-muted">PT. Logistik Pro</small>
                </div> -->
                <div class="col-4 text-center">
                    <p class="mb-5 text-muted">Penerima Dana (Grup Vendor),</p>
                    <br><br>
                    <h6 class="fw-bold text-dark border-bottom border-dark d-inline-block px-4 pb-1">{{ strtoupper($slip->grupMobil->nama_pic ?? '......................') }}</h6>
                    <br>
                    <small class="text-muted">Ttd & Nama Terang</small>
                </div>
            </div>

            <!-- Rincian Detail Tiap Trip -->
            <div class="d-print-block" style="page-break-before: always; margin-top: 50px; padding-top: 20px; border-top: 2px dashed #ccc;">
                <h6 class="text-primary fw-bold text-uppercase mb-3"><i class="bi bi-list-check me-2"></i>Rincian Detail Per Trip</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-striped border-secondary align-middle" style="font-size: 0.9rem;">
                        <thead class="bg-secondary text-white text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Tgl Muat/Bkr</th>
                                <th width="15%">Plat Nomor</th>
                                <th width="25%">Rute (Dari - Tujuan)</th>
                                <th width="10%">Volume</th>
                                <th width="15%">Harga/M3</th>
                                <th width="15%">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                $noTrip = 1;
                                $sortedTrips = $slip->trips->sortBy(function($t) {
                                    return \Carbon\Carbon::parse($t->tanggal_bongkar)->timestamp;
                                });
                            @endphp
                            @foreach($sortedTrips as $t)
                            <tr>
                                <td class="text-center">{{ $noTrip++ }}</td>
                                <td class="text-center">
                                    <span class="small text-muted">M:</span> {{ \Carbon\Carbon::parse($t->tanggal_muat)->format('d/m/y') }}<br>
                                    <span class="small text-muted">B:</span> {{ \Carbon\Carbon::parse($t->tanggal_bongkar)->format('d/m/y') }}
                                </td>
                                <td class="text-center fw-bold">{{ $t->plat_nomor }}</td>
                                <td class="text-truncate" style="max-width: 250px;" title="{{ $t->lokasiKuari->nama_lokasi ?? '-' }} -> {{ $t->proyekLokasi->lokasiProyek->nama_lokasi ?? '-' }}">
                                    <span class="text-secondary small">Dari:</span> {{ $t->lokasiKuari->nama_lokasi ?? '-' }}<br>
                                    <span class="text-secondary small">Ke:</span> {{ $t->proyekLokasi->lokasiProyek->nama_lokasi ?? '-' }}
                                </td>
                                <td class="text-center">{{ number_format($t->volume, 2, ',', '.') }} <small class="text-muted">M3</small></td>
                                <td class="text-end">Rp {{ number_format($t->harga_bayar, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold text-dark">Rp {{ number_format($t->volume * $t->harga_bayar, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                            <tr class="bg-light fw-bold border-top-2 border-dark">
                                <td colspan="4" class="text-center">TOTAL KESELURUHAN TRIP ({{ $sortedTrips->count() }} Rit)</td>
                                <td class="text-center text-primary">{{ number_format($sortedTrips->sum('volume'), 2, ',', '.') }} <small>M3</small></td>
                                <td class="text-center">-</td>
                                <td class="text-end text-success">Rp {{ number_format($slip->total_trip_ongkos, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    @media print {
        body { background-color: #fff !important; }
        .navbar, .btn, footer, .sidebar { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        .container { max-width: 100% !important; padding: 0 !important; }
        #printArea { width: 100% !important; margin: 0 !important; }
        @page { margin: 10mm; }
    }
</style>
@endsection

