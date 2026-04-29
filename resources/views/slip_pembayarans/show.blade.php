@extends('layouts.app')

@section('content')
<div class="container mb-5 d-print-none mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Detail Slip Pembayaran <span class="badge {{ $slip->status == 'draft' ? 'bg-warning text-dark' : 'bg-success' }}">{{ strtoupper($slip->status) }}</span></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('slip-pembayarans.index') }}">Slip Pembayaran</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $slip->nomor_slip }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('slip-pembayarans.index') }}" class="btn btn-secondary me-2">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            @if($slip->status == 'draft')
            <a href="{{ route('slip-pembayarans.edit', $slip->id) }}" class="btn btn-warning me-2">
                <i class="bi bi-pencil-square"></i> Revisi Slip
            </a>
            @endif
            <button onclick="printWithTitle('{{ $slip->grupMobil->nama_grup . '_' . str_replace('/', '_', $slip->nomor_slip) }}')" class="btn btn-primary">
                <i class="bi bi-printer"></i> Cetak A4
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    @if($slip->status == 'draft')
        <div class="alert alert-warning border-warning shadow-sm d-flex justify-content-between align-items-center mb-0">
            <div>
                <h5 class="mb-1 fw-bold"><i class="bi bi-clock-history"></i> Status: DRAFT / MENUNGGU PENCAIRAN</h5>
                <p class="mb-0">Tagihan ini belum memotong Kas Pembayaran Perusahaan. Silakan klik tombol di samping saat akan menyerahkan uang ke Vendor.</p>
            </div>
            <a href="{{ route('slip-pembayarans.prosesBayar', $slip->id) }}" class="btn btn-success btn-lg fw-bold shadow-sm px-4">
                <i class="bi bi-cash-coin me-2"></i> PROSES PELUNASAN KAS
            </a>
        </div>
    @else
        <div class="alert alert-success border-success shadow-sm mb-0">
            <h5 class="mb-0 fw-bold text-center"><i class="bi bi-check-circle-fill"></i> TAGIHAN LUNAS & TERCATAT DI BUKU KAS</h5>
        </div>
    @endif
</div>

<div style="overflow-x: auto; -webkit-overflow-scrolling: touch; padding-bottom: 20px;">
<div class="printable-invoice mx-auto">
    <!-- Header -->
    <div class="header-text" style="font-size: 18px; font-weight: bold; text-decoration: underline; text-align: center; margin-bottom: 20px;">SLIP PEMBAYARAN</div>

    <!-- Info Table -->
    @php
        $minDate = $slip->trips->min('tanggal_bongkar');
        $maxDate = $slip->trips->max('tanggal_bongkar');
        $periode = '-';
        if ($minDate && $maxDate) {
            $periode = \Carbon\Carbon::parse($minDate)->format('d/m/Y') . ' - ' . \Carbon\Carbon::parse($maxDate)->format('d/m/Y');
        }
    @endphp
    <table class="info-table" style="width: 100%; margin-bottom: 20px; border: none;">
        <tr>
            <td width="15%" style="border: none; padding: 2px;">Dibayarkan Kepada</td>
            <td width="45%" style="border: none; padding: 2px;">: <span class="font-bold">{{ mb_strtoupper($slip->grupMobil->nama_grup) }}</span></td>
            <td width="15%" class="text-right" style="border: none; padding: 2px;">Nomor Slip</td>
            <td width="25%" style="border: none; padding: 2px;">: {{ $slip->nomor_slip }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px;">PIC / Telp</td>
            <td style="border: none; padding: 2px;">: {{ mb_strtoupper($slip->grupMobil->nama_pic ?? '-') }} / {{ $slip->grupMobil->no_hp ?? '-' }}</td>
            <td class="text-right" style="border: none; padding: 2px;">Tanggal Cetak</td>
            <td style="border: none; padding: 2px;">: {{ \Carbon\Carbon::parse($slip->tanggal)->locale('id')->translatedFormat('l, d F Y') }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px;">Status</td>
            <td style="border: none; padding: 2px;">: {{ mb_strtoupper($slip->status) }}</td>
            <td class="text-right" style="border: none; padding: 2px;">Periode Trip</td>
            <td style="border: none; padding: 2px;">: {{ $periode }}</td>
        </tr>
    </table>

    <p style="margin-bottom: 10px;">Rincian Trip & Ritase:</p>

    <!-- Main Table -->
    <table class="table-bordered main-table">
        <thead>
            <tr>
                <th style="width: 5%;">NO</th>
                <th style="width: 45%;">RUTE (LOKASI MUAT - BONGKAR)</th>
                <th style="width: 15%;">TOTAL VOL (M3)</th>
                <th style="width: 10%;">RITASE</th>
                <th style="width: 25%;">SUBTOTAL (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($groupedTrips as $rute => $tripsRoute)
            @php 
                $volTotal = $tripsRoute->sum('volume');
                $hargaSatu = $tripsRoute->first()->harga_bayar;
                $subtot = $volTotal * $hargaSatu;
            @endphp
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td class="text-left font-bold">{{ mb_strtoupper($rute) }}</td>
                <td class="text-center">{{ number_format($volTotal, 2, ',', '.') }}</td>
                <td class="text-center">{{ $tripsRoute->count() }}x rit</td>
                <td class="text-right">Rp {{ number_format($subtot, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            
            <!-- Calculations -->
            <tr style="font-weight: bold; background-color: #f9f9f9;">
                <td colspan="4" class="text-right">TOTAL NILAI TRIP (KOTOR)</td>
                <td class="text-right">Rp {{ number_format($slip->total_trip_ongkos, 0, ',', '.') }}</td>
            </tr>
            @if($slip->potongan_material > 0)
            <tr style="font-weight: bold; color: red;">
                <td colspan="4" class="text-right">POTONGAN MATERIAL (-)</td>
                <td class="text-right">- Rp {{ number_format($slip->potongan_material, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr style="font-weight: bold; color: red;">
                <td colspan="4" class="text-right">POTONGAN HUTANG / KAS BON (-)</td>
                <td class="text-right">- Rp {{ number_format($slip->potongan_kasbon, 0, ',', '.') }}</td>
            </tr>
            <tr style="background-color: #e0f7fa; font-weight: bold;">
                <td colspan="4" class="text-right" style="font-size: 14px;">TOTAL DIBAYARKAN (BERSIH)</td>
                <td class="text-right" style="font-size: 14px; color: #00796b;">Rp {{ number_format($slip->total_bersih_dibayar, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="5" class="text-right" style="font-size: 11px; font-style: italic; color: #555; border: none !important;">
                    * Sisa Hutang / Kas Bon saat ini: Rp {{ number_format($sisa_kasbon, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="terbilang-box" style="margin-top: 20px; font-style: italic; background: #fffde7; padding: 15px; border: 1px dashed #333;">
        <strong>Terbilang:</strong> <br> 
        # {{ mb_strtoupper(trim($terbilang)) }} #
    </div>

    <table style="width: 100%; margin-top: 50px; border: none;">
        <tr>
            <td style="width: 50%; text-align: center; border: none;">
                Mengetahui / Menyetujui,<br><br><br><br><br>
                <strong style="text-decoration: underline;">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</strong><br>
                <span style="font-size: 11px; color: #555;">Pihak Perusahaan / Keuangan</span>
            </td>
            <td style="width: 50%; text-align: center; border: none;">
                Penerima Dana,<br><br><br><br><br>
                <strong style="text-decoration: underline;">{{ mb_strtoupper($slip->grupMobil->nama_pic ?? '..........................................') }}</strong><br>
                <span style="font-size: 11px; color: #555;">Ketua Grup / Vendor</span>
            </td>
        </tr>
    </table>

    <div class="page-break"></div>
    <div style="text-align: center; font-weight: bold; font-size: 14px; margin-bottom: 20px; text-decoration: underline;">
        LAMPIRAN RINCIAN PER TRIP
    </div>

    @php 
        $groupedByLokasi = $slip->trips->groupBy(function($t) {
            return $t->proyekLokasi->lokasiProyek->nama_lokasi ?? 'Tidak Diketahui';
        })->sortKeys();
    @endphp

    @foreach($groupedByLokasi as $lokasi => $tripsInLokasi)
        @php
            $tripsSorted = $tripsInLokasi->sortBy('plat_nomor');
            $noTripLokasi = 1;
        @endphp
        <div style="font-weight: bold; margin-bottom: 5px; padding-top: 10px;">LOKASI BONGKAR: {{ mb_strtoupper($lokasi) }}</div>
        
        <table class="table-bordered info-table" style="margin-bottom: 20px;">
            <thead>
                <tr style="background-color: #00B0F0 !important; color: #000;">
                    <th class="text-center" style="width: 5%;">NO</th>
                    <th class="text-center" style="width: 15%;">TANGGAL</th>
                    <th class="text-center" style="width: 15%;">PLAT NOMOR</th>
                    <th class="text-center" style="width: 20%;">LOKASI MUAT</th>
                    <th class="text-center" style="width: 15%;">VOLUME (M3)</th>
                    <th class="text-center" style="width: 15%;">HARGA/M3</th>
                    <th class="text-center" style="width: 15%;">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tripsSorted as $t)
                <tr>
                    <td class="text-center">{{ $noTripLokasi++ }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($t->tanggal_bongkar)->format('d/m/Y') }}</td>
                    <td class="text-center font-bold">{{ $t->plat_nomor }}</td>
                    <td class="text-center">{{ $t->lokasiKuari->nama_lokasi ?? '-' }}</td>
                    <td class="text-center">{{ number_format($t->volume, 2, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($t->harga_bayar, 0, ',', '.') }}</td>
                    <td class="font-bold text-right">Rp {{ number_format($t->volume * $t->harga_bayar, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="4" class="text-center">SUBTOTAL LOKASI {{ mb_strtoupper($lokasi) }} ({{ $tripsSorted->count() }} Rit)</td>
                    <td class="text-center">{{ number_format($tripsSorted->sum('volume'), 2, ',', '.') }}</td>
                    <td class="text-center">-</td>
                    <td class="text-right text-success">Rp {{ number_format($tripsSorted->sum(function($x){ return $x->volume * $x->harga_bayar; }), 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach

</div>
</div>

<style>
/* Style Base Layout Area (Copied from Invoice) */
.printable-invoice {
    background: #fff;
    padding: 30px 40px;
    margin: 0 auto;
    font-family: Arial, Helvetica, sans-serif;
    color: #000;
    max-width: 950px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    font-size: 12px;
}

.printable-invoice table {
    width: 100%;
    border-collapse: collapse;
}

.printable-invoice .main-table th, 
.printable-invoice .main-table td, 
.printable-invoice .table-bordered th,
.printable-invoice .table-bordered td {
    border: 1px solid #000;
    padding: 6px;
}

.printable-invoice th {
    background-color: #f2f2f2;
    -webkit-print-color-adjust: exact;
    text-align: center;
}

.printable-invoice .table-bordered thead th {
    background-color: #00B0F0 !important;
    color: #000 !important;
    -webkit-print-color-adjust: exact;
}

.printable-invoice .bg-light { background-color: #eee !important; -webkit-print-color-adjust: exact; }
.printable-invoice .font-bold { font-weight: bold; }
.printable-invoice .text-center { text-align: center; }
.printable-invoice .text-right { text-align: right; }
.printable-invoice .text-left { text-align: left; }
.page-break { display: none; margin: 30px 0; border-top: 2px dashed #ccc; }

/* OVERRIDE KETIKA DI PRINTER / SIMPAN PDF */
@media print {
    @page {
        margin: 5mm; 
        size: A4 portrait;
    }

    body { background-color: #fff; margin: 0; padding: 0; }
    
    /* Menyembunyikan Navbar dan Footer Bawaan App Layout */
    nav, header, footer, .d-print-none, .sidebar, aside { display: none !important; }

    /* Bypass semua pembatasan lebar dan flex dari Bootstrap (Container & Grid) */
    html, body, #app, main, .content, .container, .container-fluid, .row { 
        height: auto !important; 
        overflow: visible !important; 
        width: 100% !important; 
        max-width: 100% !important; 
        margin: 0 !important; 
        padding: 0 !important;
        flex: 0 0 100% !important;
        position: static !important;
    }
    
    .printable-invoice {
        display: block !important;
        visibility: visible !important;
        position: absolute; 
        left: 0;
        top: 0;
        width: 100% !important;
        max-width: window.innerWidth !important;
        padding: 0 !important;
        margin: 0 !important;
        box-shadow: none !important;
        border: none !important;
    }
    
    .printable-invoice table {
        width: 100% !important;
        table-layout: fixed;
    }
    
    .page-break { display: block; page-break-after: always; height: 1px; border: none; margin:0; }
    tr { page-break-inside: avoid; }
    
    .printable-invoice th,
    .printable-invoice .table-bordered thead th {
        background-color: #00B0F0 !important;
        color: #000 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .printable-invoice .bg-light, .printable-invoice .total-row {
        background-color: #f0f0f0 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .terbilang-box { background: #fffde7 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}
</style>

@push('scripts')
<script>
    function printWithTitle(title) {
        var originalTitle = document.title;
        document.title = title;
        window.print();
        setTimeout(function() {
            document.title = originalTitle;
        }, 1000);
    }
</script>
@endpush
@endsection
