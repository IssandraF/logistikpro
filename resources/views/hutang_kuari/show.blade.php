@extends('layouts.app')

@section('content')
@php
    function formatTerbilang($nilai) {
        $nilai = abs($nilai);
        $huruf = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];
        $temp = "";
        if ($nilai < 12) { $temp = " ". $huruf[$nilai]; }
        else if ($nilai <20) { $temp = formatTerbilang($nilai - 10). " Belas"; }
        else if ($nilai < 100) { $temp = formatTerbilang(floor($nilai/10))." Puluh". formatTerbilang($nilai % 10); }
        else if ($nilai < 200) { $temp = " Seratus" . formatTerbilang($nilai - 100); }
        else if ($nilai < 1000) { $temp = formatTerbilang(floor($nilai/100)) . " Ratus" . formatTerbilang($nilai % 100); }
        else if ($nilai < 2000) { $temp = " Seribu" . formatTerbilang($nilai - 1000); }
        else if ($nilai < 1000000) { $temp = formatTerbilang(floor($nilai/1000)) . " Ribu" . formatTerbilang($nilai % 1000); }
        else if ($nilai < 1000000000) { $temp = formatTerbilang(floor($nilai/1000000)) . " Juta" . formatTerbilang($nilai % 1000000); }
        else if ($nilai < 1000000000000) { $temp = formatTerbilang(floor($nilai/1000000000)) . " Milyar" . formatTerbilang($nilai % 1000000000); }
        return $temp;
    }
@endphp

<!-- Control Panel (d-print-none hide from print mode) -->
<div class="container mb-5 d-print-none mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Nota Kewajiban Tagihan Kuari <span class="badge bg-secondary">{{ $kuari->nama_lokasi }}</span></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('hutang-kuari.index') }}">Hutang Kuari</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Nota Tagihan</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('hutang-kuari.exportDetailCsv', ['id' => $kuari->id] + request()->query()) }}" class="btn btn-success shadow-sm">
                <i class="bi bi-file-earmark-excel"></i> Export CSV
            </a>
            <button onclick="window.print()" class="btn btn-primary shadow-sm">
                <i class="bi bi-printer"></i> Cetak PDF / Print Tagihan
            </button>
        </div>
    </div>
    
    <div class="alert alert-info">
        <strong>PENTING:</strong> Data di bawah adalah kompilasi seluruh Trip angkut logistik yang berasal dari Kuari <b>{{ $kuari->nama_lokasi }}</b>. Nilai hutang dipatok datar berdasarkan <i>Jumlah Ritase (Trip)</i> dikalikan Tarif.
    </div>

    <div class="card shadow-sm border-0 mb-4 d-print-none">
        <div class="card-body">
            <form action="{{ route('hutang-kuari.show', $kuari->id) }}" method="GET" class="row gx-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Mulai Tanggal DO</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sampai Tanggal DO</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter Rincian</button>
                    <a href="{{ route('hutang-kuari.show', $kuari->id) }}" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= AREA CETAK LAYOUT ================= -->
<div class="printable-invoice">

    <div class="header-text" style="font-size: 18px; font-weight: bold; text-decoration: underline; text-align: center; margin-bottom: 5px;">LAMPIRAN TAGIHAN MATERIAL KUARI</div>
    @if(request('start_date') && request('end_date'))
        <div class="text-center mb-4" style="font-size: 14px; font-weight: bold;">
            PERIODE: {{ \Carbon\Carbon::parse(request('start_date'))->format('d-m-Y') }} s/d {{ \Carbon\Carbon::parse(request('end_date'))->format('d-m-Y') }}
        </div>
    @else
        <div style="margin-bottom: 25px;"></div>
    @endif

    <table class="info-table" style="width: 100%; margin-bottom: 20px; border: none;">
        <tr>
            <td width="20%" style="border: none; padding: 2px;"><strong>Nama Tambang</strong></td>
            <td width="30%" style="border: none; padding: 2px;">: <span class="font-bold">{{ mb_strtoupper($kuari->nama_lokasi) }}</span></td>
            <td width="20%" class="text-right" style="border: none; padding: 2px;"><strong>Tanggal Cetak / Opname</strong></td>
            <td width="30%" style="border: none; padding: 2px;">: {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px;"><strong>Kepada Pemasok</strong></td>
            <td style="border: none; padding: 2px;">: PT. Logistik Pro</td>
            <td class="text-right" style="border: none; padding: 2px;"><strong>Berdasarkan Tarif (per Rit)</strong></td>
            <td style="border: none; padding: 2px;">: <b>Rp {{ number_format($kuari->harga_material_default, 0, ',', '.') }}</b></td>
        </tr>
    </table>

    <!-- Tabel Rincian -->
    <table class="table-bordered main-table">
        <thead>
            <tr>
                <th style="width: 5%;">NO</th>
                <th style="width: 15%;">TGL MUAT/BKR</th>
                <th style="width: 15%;">PLAT NOMOR</th>
                <th style="width: 15%;">JENIS ANGKUT</th>
                <th style="width: 25%;">TUJUAN PROYEK / LOKASI</th>
                <th style="width: 10%;">VOLUME M3</th>
                <th style="width: 15%;">TAGIHAN HUTANG</th>
            </tr>
        </thead>
        <tbody>
            @forelse($trips as $trip)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">
                    <span class="small text-muted">M:</span> {{ \Carbon\Carbon::parse($trip->tanggal_muat)->format('d/m/y') }}<br>
                    <span class="small text-muted">B:</span> {{ \Carbon\Carbon::parse($trip->tanggal_bongkar)->format('d/m/y') }}
                </td>
                <td class="text-center font-bold">{{ $trip->plat_nomor }}</td>
                <td class="text-center">{{ $trip->jenisJasa->nama_js ?? 'Kuari/Beli Putus' }}</td>
                <td>{{ $trip->proyekLokasi->proyek->nama_proyek ?? '-' }} <br> <small class="text-muted">L: {{ $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? '-' }}</small></td>
                <td class="text-center">{{ number_format($trip->volume, 2, ',', '.') }} M3</td>
                <td class="text-right">Rp {{ number_format($kuari->harga_material_default, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-5 font-italic">Tidak ditemukan data Trip untuk Kuari tambang ini.</td>
            </tr>
            @endforelse
            
            <tr style="background-color: #f0f0f0; font-weight: bold;">
                <td colspan="5" class="text-right font-bold h6 m-0 py-3">TOTAL KESELURUHAN ({{ $totalTrip }} Ritase)</td>
                <td class="text-center h6 m-0">{{ number_format($trips->sum('volume'), 2, ',', '.') }} M3</td>
                <td class="text-right h6 m-0 text-danger">Rp {{ number_format($totalHutang, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="terbilang-box" style="margin-top: 30px; font-style: italic; background: #fffde7; padding: 15px; border: 1px dashed #ccc;">
        <strong>Terbilang:</strong> <br> 
        # {{ mb_strtoupper(trim(formatTerbilang($totalHutang))) }} RUPIAH #
    </div>

    <table style="width: 100%; margin-top: 50px; border: none; page-break-inside: avoid;">
        <tr>
            <td style="width: 60%; border: none;"></td>
            <td style="width: 40%; text-align: center; border: none;">
                Disetujui / Disepakati Oleh<br><br><br><br><br><br>
                <div style="border-bottom: 1px solid #000; display: inline-block; width: 60%; margin-bottom: 5px;"></div><br>
                <strong>( Wakil / Mandor Kuari {{ $kuari->nama_lokasi }} )</strong>
            </td>
        </tr>
    </table>

</div>

<!-- CSS Styling Khusus Print/Tampilan Mirip PDF -->
<style>
/* Style Base Layout Area */
.printable-invoice {
    background: #fff;
    padding: 30px 40px;
    margin: 0 auto;
    font-family: Arial, Helvetica, sans-serif;
    color: #000;
    max-width: 950px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    font-size: 13px;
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
    padding: 8px;
}

.printable-invoice th {
    background-color: #e9ecef;
    -webkit-print-color-adjust: exact;
    text-align: center;
}

.printable-invoice .table-bordered thead th {
    background-color: #343a40 !important;
    color: #fff !important;
    -webkit-print-color-adjust: exact;
}

.printable-invoice .font-bold { font-weight: bold; }
.printable-invoice .text-center { text-align: center; }
.printable-invoice .text-right { text-align: right; }

/* OVERRIDE KETIKA DI PRINTER / SIMPAN PDF */
@media print {
    @page { margin: 8mm; size: A4 portrait;}

    body { background-color: #fff; margin: 0; padding: 0; }
    
    /* Menyembunyikan Navbar dan Footer Bawaan App Layout */
    nav, header, footer, .d-print-none, .sidebar, aside { display: none !important; }

    html, body, #app, main, .content, .container, .container-fluid, .row, .col-md-10 { 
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

    .printable-invoice .table-bordered thead th {
        background-color: #ccc !important;
        color: #000 !important;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }
    
    .terbilang-box { background: #fff !important; -webkit-print-color-adjust: exact; }
    tr { page-break-inside: avoid; }
}
</style>

@endsection

