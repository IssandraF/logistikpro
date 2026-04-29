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

    $isUG = str_contains(strtolower($invoice->jenisJasa->nama_js ?? ''), 'ug') || str_contains(strtolower($invoice->jenisJasa->nama_js ?? ''), 'upah gendong');
    
    // Sort and Group for Detailed Attachment/Rekap
    $sortedGroupedTrips = $invoice->trips->groupBy(function($t){
        return mb_strtoupper($t->proyekLokasi->lokasiProyek->nama_lokasi ?? 'TIDAK DIKETAHUI');
    })->map(function($trips) {
        return $trips->sortBy([['tanggal_bongkar', 'asc'], ['plat_nomor', 'asc']])->values();
    });

    // Sort Rowspan for CBM Main Table
    $sortedSummary = $invoice->trips->sortBy(function($item) {
        return \Carbon\Carbon::parse($item->tanggal_bongkar)->timestamp;
    })->groupBy(function($item) {
        return \Carbon\Carbon::parse($item->tanggal_muat)->format('Y-m-d') . '|' . \Carbon\Carbon::parse($item->tanggal_bongkar)->format('Y-m-d') . '|' . $item->proyek_lokasi_id;
    });
@endphp

<div class="container mb-5 d-print-none mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Detail Invoice <span class="badge {{ $isUG ? 'bg-warning text-dark' : 'bg-info' }}">{{ $isUG ? 'UPAH GENDONG (UG)' : 'CBM' }}</span></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('invoices.index') }}">Invoices</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $invoice->nama_invoice }}</li>
                </ol>
            </nav>
        </div>
        <div>
            @if($invoice->status == 'draft')
                <button class="btn btn-warning me-2">Ajukan</button>
            @endif
            <a href="{{ route('invoices.exportExcel', $invoice->id) }}" class="btn btn-success me-2">
                <i class="bi bi-file-earmark-excel"></i> Ekspor Excel
            </a>
            <button onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer"></i> Cetak PDF
            </button>
        </div>

    </div>
</div>

<div style="overflow-x: auto; -webkit-overflow-scrolling: touch; padding-bottom: 20px;">
<div class="printable-invoice mx-auto">

@if($isUG)
<div class="header">
        <h1 style="margin:0; font-size: 24px; border-bottom: 3px double #333; padding-bottom: 10px; margin-bottom: 20px;">INVOICE</h1>
    </div>

    <table class="info-table" style="width: 100%; margin-bottom: 20px; border: none;">
        <tr>
            <td style="width: 15%; border: none; padding: 4px;"><strong>Kepada</strong></td>
            <td style="width: 35%; border: none; padding: 4px;">: {{ mb_strtoupper($invoice->kepada_custom ?: ($invoice->proyek->nama_proyek ?? 'PT. WIRA AGUNG')) }}</td>
            <td style="width: 20%; border: none; padding: 4px;"><strong>Nomor</strong></td>
            <td style="width: 30%; border: none; padding: 4px;">: {{ $invoice->nama_invoice }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 4px;"><strong>Pemasok</strong></td>
            <td style="border: none; padding: 4px;">: {{ strtoupper($owner->nama ?? 'Pimpinan Perusahaan') }}</td>
            <td style="border: none; padding: 4px;"><strong>Tanggal</strong></td>
            <td style="border: none; padding: 4px;">: {{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->locale('id')->translatedFormat('l, d F Y') }}</td>
        </tr>
    </table>

    <p style="font-style: italic;">Mohon dibayarkan sesuai dengan rincian berikut:</p>

    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">NO</th>
                <th style="width: 15%; text-align: center;">TGL MUAT/BKR</th>
                <th style="width: 20%; text-align: center;">STA</th>
                <th style="width: 15%; text-align: center;">ITEM</th>
                <th style="width: 10%; text-align: center;">RITASE</th>
                <th style="width: 10%; text-align: center;">VOL (M3)</th>
                <th style="width: 12%; text-align: right;">HARGA (Rp)</th>
                <th style="width: 13%; text-align: right;">NILAI PO (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $ugSummary = $invoice->trips->sortBy(function($item) {
                    return \Carbon\Carbon::parse($item->tanggal_bongkar)->timestamp;
                })->groupBy(function($item) {
                    return \Carbon\Carbon::parse($item->tanggal_muat)->format('Y-m-d') . '|' . \Carbon\Carbon::parse($item->tanggal_bongkar)->format('Y-m-d') . '|' . $item->proyek_lokasi_id;
                });
                $noUg = 1;
                $lastDateUg = null; // Track The Output Date
            @endphp
            @foreach($ugSummary as $groupKey => $items)
                @php
                    $currentDateCombo = \Carbon\Carbon::parse($items->first()->tanggal_muat)->format('Y-m-d') . '|' . \Carbon\Carbon::parse($items->first()->tanggal_bongkar)->format('Y-m-d');
                    $bongkarDate = \Carbon\Carbon::parse($items->first()->tanggal_bongkar);
                    
                    $displayDate = ($currentDateCombo !== $lastDateUg) ? \Carbon\Carbon::parse($items->first()->tanggal_muat)->format('d/m/y') . '<br>' . $bongkarDate->locale('id')->translatedFormat('d M Y') : '';
                    $borderTop = ($currentDateCombo !== $lastDateUg && $noUg > 1) ? 'border-top: 2px solid #000 !important;' : '';
                    $lastDateUg = $currentDateCombo;
                @endphp
                <tr>
                    <td class="text-center" style="{{ $borderTop }}">{{ $noUg++ }}</td>
                    <td class="text-center" style="{{ $borderTop }}">{!! $displayDate !!}</td>
                    <td class="text-center" style="{{ $borderTop }}">{{ $items->first()->proyekLokasi->lokasiProyek->nama_lokasi ?? '-' }}</td>
                    <td class="text-center" style="{{ $borderTop }}">UG - {{ $items->pluck('lokasiKuari.nama_lokasi')->filter()->unique()->implode(', ') ?: '-' }}</td>
                    <td class="text-center" style="{{ $borderTop }}">{{ $items->count() }} Rit</td>
                    <td class="text-center" style="{{ $borderTop }}">{{ number_format($items->sum('volume'), 2, ',', '.') }}</td>
                    <td class="text-right" style="{{ $borderTop }}">{{ number_format($items->first()->harga_trip, 0, ',', '.') }}</td>
                    <td class="text-right" style="{{ $borderTop }}">{{ number_format($items->sum('total_harga'), 0, ',', '.') }}</td>
                </tr>
            @endforeach
            
            @if($invoice->is_potong_material)
                <tr class="font-bold">
                    <td colspan="4" class="text-right">TOTAL HARGA KOTOR</td>
                    <td class="text-center">{{ $invoice->trips->count() }} Rit</td>
                    <td class="text-center">{{ number_format($invoice->total_kubikasi, 2, ',', '.') }}</td>
                    <td></td>
                    <td class="text-right">{{ number_format($invoice->total_harga + $invoice->total_potongan, 0, ',', '.') }}</td>
                </tr>
                <tr class="font-bold text-danger" style="color: red;">
                    <td colspan="7" class="text-right">POTONGAN MATERIAL</td>
                    <td class="text-right">- {{ number_format($invoice->total_potongan, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row bg-light font-bold">
                    <td colspan="7" class="text-right">TOTAL NILAI PO (BERSIH)</td>
                    <td class="text-right">{{ number_format($invoice->total_harga, 0, ',', '.') }}</td>
                </tr>
            @else
                <tr class="total-row bg-light font-bold">
                    <td colspan="4" class="text-right">TOTAL NILAI PO</td>
                    <td class="text-center">{{ $invoice->trips->count() }} Rit</td>
                    <td class="text-center">{{ number_format($invoice->total_kubikasi, 2, ',', '.') }}</td>
                    <td></td>
                    <td class="text-right">{{ number_format($invoice->total_harga, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="terbilang-box" style="margin: 20px 0; padding: 15px; border: 1px dashed #333; font-weight: bold; background: #fffde7;">
        TERBILANG: # {{ mb_strtoupper(trim(formatTerbilang($invoice->total_harga))) }} RUPIAH #
    </div>

    <div class="footer" style="display: flex; margin-top: 40px;">
        <div style="flex: 2;">
            <strong>{{ $keterangan }}</strong><br>
            Bank: {{ $owner->nama_bank ?? '...' }}<br>
            No. Rekening: {{ $owner->no_rek ?? '...' }}<br>
            Atas Nama: {{ $owner->atas_nama ?? '...' }}
        </div>
        <div style="flex: 1; text-align: center;">
            {{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->locale('id')->translatedFormat('l, d F Y') }}<br>
            Hormat kami,<br><br><br><br>
            <strong>{{ strtoupper($invoice->nama_ttd ?: ($owner->nama ?? 'Pimpinan Perusahaan')) }}</strong>
        </div>
    </div>

    <div class="page-break"></div>
    <div class="rekap-section" style="margin-top: 20px; border-top: 2px solid #444; padding-top: 20px;">
        <h2 style="text-align: center;">REKAP UPAH GENDONG</h2>
        
        @foreach($sortedGroupedTrips as $lokasi => $trips)
            <p style="margin-top: 15px;"><strong>Lokasi Bongkaran: {{ mb_strtoupper($lokasi) }}</strong></p>
            <table class="rekap-table">
                <thead>
                    <tr>
                        <th style="width: 5%; text-align: center;">NO</th>
                        <th style="text-align: center;">TGL MUAT & BONGKAR</th>
                        <th>PLAT NOMOR</th>
                        <th>MUAT</th>
                        <th>VOLUME (M3)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($trips as $trip)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{!! \Carbon\Carbon::parse($trip->tanggal_muat)->format('d/m/y') . '<br>' . \Carbon\Carbon::parse($trip->tanggal_bongkar)->locale('id')->translatedFormat('l, d M Y') !!}</td>
                            <td class="text-center">{{ $trip->plat_nomor }}</td>
                            <td class="text-center">{{ $trip->lokasiKuari->nama_lokasi ?? '-' }}</td>
                            <td class="text-center">{{ number_format($trip->volume, 3, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr class="total-row bg-light font-bold">
                        <td colspan="4" class="text-center">TOTAL VOLUME REKAP {{ mb_strtoupper($lokasi) }}</td>
                        <td class="text-center">{{ number_format($trips->sum('volume'), 2, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        @endforeach
    </div>

@else
<div class="header-text" style="font-size: 16px; font-weight: bold; text-decoration: underline; text-align: center; margin-bottom: 20px;">INVOICE</div>

    <table class="info-table" style="width: 100%; margin-bottom: 20px; border: none;">
        <tr>
            <td width="10%" style="border: none; padding: 2px;">Kepada</td>
            <td width="50%" style="border: none; padding: 2px;">: <span class="font-bold">{{ mb_strtoupper($invoice->kepada_custom ?: ($invoice->proyek->nama_proyek ?? 'PT. WIRA AGUNG')) }}</span></td>
            <td width="10%" class="text-right" style="border: none; padding: 2px;">Nomor</td>
            <td width="50%" style="border: none; padding: 2px;">: {{ $invoice->nama_invoice }}</td>
        </tr>
        <tr>
            <td style="border: none; padding: 2px;">Pemasok</td>
            <td style="border: none; padding: 2px;">: {{ strtoupper($owner->nama ?? 'Pimpinan Perusahaan') }}</td>
            <td class="text-right" style="border: none; padding: 2px;">Tanggal</td>
            <td style="border: none; padding: 2px;">: {{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->locale('id')->translatedFormat('l, d F Y') }}</td>
        </tr>
    </table>

    <p style="margin-bottom: 10px;">Mohon dibayarkan sesuai dengan rincian berikut:</p>

    <table class="table-bordered main-table">
        <thead>
            <tr>
                <th style="width: 5%;">NO</th>
                <th style="width: 20%;">TGL MUAT/BKR</th>
                <th style="width: 15%;">STA / LOKASI</th>
                <th style="width: 10%;">MATERIAL</th>
                <th style="width: 10%;">RITASE</th>
                <th style="width: 10%;">VOL (M3)</th>
                <th style="width: 15%;">Harga (Rp)</th>
                <th style="width: 15%;">Nilai PO (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $noSummary = 1; 
                $lastDateCbm = null; // Track Date Output
            @endphp
            @foreach($sortedSummary as $groupKey => $items)
                @php
                    $currentDateCombo = \Carbon\Carbon::parse($items->first()->tanggal_muat)->format('Y-m-d') . '|' . \Carbon\Carbon::parse($items->first()->tanggal_bongkar)->format('Y-m-d');
                    $bongkarDate = \Carbon\Carbon::parse($items->first()->tanggal_bongkar);
                    
                    $displayDate = ($currentDateCombo !== $lastDateCbm) ? \Carbon\Carbon::parse($items->first()->tanggal_muat)->translatedFormat('l, d M Y') . '<br>' . $bongkarDate->translatedFormat('l, d M Y') : '';
                    $borderTop = ($currentDateCombo !== $lastDateCbm && $noSummary > 1) ? 'border-top: 2px solid #000 !important;' : '';
                    $lastDateCbm = $currentDateCombo;
                @endphp
                <tr>
                    <td class="text-center" style="{{ $borderTop }}">{{ $noSummary++ }}</td>
                    <td class="text-center" style="{{ $borderTop }}">{!! $displayDate !!}</td>
                    <td class="text-center"style="{{ $borderTop }}">{{ $items->first()->proyekLokasi->lokasiProyek->nama_lokasi ?? '-' }}</td>
                    <td class="text-center" style="{{ $borderTop }}">CBM</td>
                    <td class="text-center" style="{{ $borderTop }}">{{ $items->count() }} Rit</td>
                    <td class="text-right" style="{{ $borderTop }}">{{ number_format($items->sum('volume'), 2, ',', '.') }}</td>
                    <td class="text-right" style="{{ $borderTop }}">Rp {{ number_format($items->first()->harga_trip, 0, ',', '.') }}</td>
                    <td class="text-right" style="{{ $borderTop }}">Rp {{ number_format($items->sum('total_harga'), 0, ',', '.') }}</td>
                </tr>
            @endforeach
            
            @if($invoice->is_potong_material)
                <tr style="font-weight: bold;">
                    <td colspan="4" class="text-center">TOTAL HARGA KOTOR</td>
                    <td class="text-center">{{ $invoice->trips->count() }} Rit</td>
                    <td class="text-right">{{ number_format($invoice->total_kubikasi, 2, ',', '.') }}</td>
                    <td></td>
                    <td class="text-right">Rp {{ number_format($invoice->total_harga + $invoice->total_potongan, 0, ',', '.') }}</td>
                </tr>
                <tr style="font-weight: bold; color: red;">
                    <td colspan="7" class="text-right">POTONGAN MATERIAL</td>
                    <td class="text-right">- Rp {{ number_format($invoice->total_potongan, 0, ',', '.') }}</td>
                </tr>
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="7" class="text-right">TOTAL NILAI PO (BERSIH)</td>
                    <td class="text-right">Rp {{ number_format($invoice->total_harga, 0, ',', '.') }}</td>
                </tr>
            @else
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="4" class="text-center">TOTAL NILAI PO</td> <td class="text-center">{{ $invoice->trips->count() }} Rit</td>
                    <td class="text-right">{{ number_format($invoice->total_kubikasi, 2, ',', '.') }}</td>
                    <td></td>
                    <td class="text-right">Rp {{ number_format($invoice->total_harga, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div style="margin-top: 30px; font-style: italic; background: #f9f9f9; padding: 10px; border-left: 5px solid #ccc;">
        <strong>Terbilang:</strong> <br> 
        # {{ mb_strtoupper(trim(formatTerbilang($invoice->total_harga))) }} RUPIAH #
    </div>

    <div style="margin-top: 20px;">
        <p><strong>{{ $keterangan }}</strong><br>
           {{ $owner->nama_bank ?? '...' }}: {{ $owner->no_rek ?? '...' }} A.n {{ $owner->atas_nama ?? '...' }}
        </p>
    </div>

    <table style="width: 100%; margin-top: 50px; border: none;">
        <tr>
            <td style="width: 70%; border: none;"></td>
            <td style="width: 30%; text-align: center; border: none;">
                {{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->locale('id')->translatedFormat('l, d F Y') }}<br>
                Hormat kami,<br><br><br><br><br>
                <strong>{{ strtoupper($invoice->nama_ttd ?: ($owner->nama ?? 'Pimpinan Perusahaan')) }}</strong><br>
            </td>
        </tr>
    </table>

    @foreach($sortedGroupedTrips as $lokasi => $trips)
        <div class="page-break"></div>
        
        <div style="text-align: center; font-weight: bold; font-size: 14px; margin-bottom: 10px;">
            REKAP PENGIRIMAN CBM KE {{ strtoupper($invoice->proyek->nama_proyek ?? 'WIRA AGUNG') }}<br>
            PENGIRIM {{ strtoupper($owner->nama ?? 'PERUSAHAAN') }}
        </div>

        <div style="font-weight: bold; margin-bottom: 5px;">LOKASI BONGKARAN: {{ strtoupper($lokasi) }}</div>
        
        <table class="table-bordered info-table">
            <thead>
                <tr style="background-color: #00B0F0 !important; color: #000;">
                    <th class="text-center" style="width: 5%;">NO</th>
                    <th class="text-center">TGL MUAT & BONGKAR</th>
                    <th class="text-center">Jenis Angkutan</th>
                    <th class="text-center">PLAT NOMOR</th>
                    <th class="text-center">KET</th>
                    <th class="text-center">VOLUME (M3)</th>
                    <th class="text-center">TOTAL VOLUME (M3)</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $totalVolumeLokasi = 0; 
                    $tripsByDate = $trips->groupBy(fn($t) => \Carbon\Carbon::parse($t->tanggal_muat)->format('Y-m-d') . '|' . \Carbon\Carbon::parse($t->tanggal_bongkar)->format('Y-m-d'));
                @endphp

                @foreach($tripsByDate as $tanggalCombo => $dailyTrips)
                    @php 
                        $dailyVolume = $dailyTrips->sum('volume');
                        $totalVolumeLokasi += $dailyVolume;
                        $no = 1; 
                    @endphp

                    @foreach($dailyTrips as $idx => $trip)
                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        
                        <td class="text-center" style="border-bottom: {{ $idx === $dailyTrips->count() - 1 ? '1px solid #000' : 'none' }}; border-top: {{ $idx === 0 ? '1px solid #000' : 'none' }};">
                            @if ($idx === 0)
                                <span class="small text-muted">M:</span> {{ \Carbon\Carbon::parse($trip->tanggal_muat)->translatedFormat('l, d M Y') }}<br>
                                <span class="small text-muted">B:</span> {{ \Carbon\Carbon::parse($trip->tanggal_bongkar)->translatedFormat('l, d M Y') }}
                            @endif
                        </td>
                        
                        <td class="text-center">DT</td>
                        <td class="font-bold text-center">{{ $trip->plat_nomor }}</td>
                        <td class="text-center">{{ $trip->lokasiKuari->nama_lokasi ?? '-' }}</td>
                        <td class="text-right">{{ number_format($trip->volume, 2, ',', '.') }}</td>
                        
                        <td class="font-bold text-right" style="border-bottom: {{ $idx === $dailyTrips->count() - 1 ? '1px solid #000' : 'none' }}; border-top: {{ $idx === 0 ? '1px solid #000' : 'none' }}; background: {{ $idx === 0 ? '#f0f0f0' : 'transparent' }};">
                            {{ $idx === 0 ? number_format($dailyVolume, 2, ',', '.') : '' }}
                        </td>
                    </tr>
                    @endforeach
                @endforeach
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="6" class="text-center font-bold">TOTAL VOLUME</td>
                    <td class="font-bold text-right">{{ number_format($totalVolumeLokasi, 2, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    @endforeach
@endif

    <div class="page-break"></div>
    <div style="text-align: center; font-weight: bold; font-size: 14px; margin-bottom: 20px; text-decoration: underline;">
        LAMPIRAN BUKTI DELIVERY ORDER (DO)
    </div>

    <table style="width: 100%; border-collapse: collapse; border: none;">
        <tr>
        @php $imgCount = 0; @endphp
        
        @foreach($sortedGroupedTrips as $lokasi => $trips)
            @foreach($trips as $trip)
                @if($trip->bukti_do)
                    <td style="width: 50%; padding: 10px; text-align: center; vertical-align: bottom; border: 1px dashed #ccc;">
                        
                        <div style="font-weight: bold; font-size: 11px; margin-bottom: 5px;">
                            {{ $trip->plat_nomor }} - {{ \Carbon\Carbon::parse($trip->tanggal_bongkar)->format('d/m/Y') }}
                        </div>
                        <div style="font-size: 10px; margin-bottom: 10px;">
                            Vol: {{ $trip->volume }} M3 | Lok: {{ $lokasi }}
                        </div>
                        
                        @php
                            $pathDO = $trip->bukti_do;
                            $base64DO = null;
                            if(!empty($pathDO)) {
                                // Karena logistikpro menggunakan laragon dan symlink, filenya ada di storage/app/public/
                                $alamatFisik = storage_path('app/public/' . $pathDO);
                                $alamatFisik = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $alamatFisik);
                                
                                if(file_exists($alamatFisik)) {
                                    $ekstensi = pathinfo($alamatFisik, PATHINFO_EXTENSION);
                                    if(strtolower($ekstensi) == 'jpg') $ekstensi = 'jpeg';
                                    $dataGambar = file_get_contents($alamatFisik);
                                    $base64DO = 'data:image/' . $ekstensi . ';base64,' . base64_encode($dataGambar);
                                }
                            }
                        @endphp
                        
                        @if($base64DO)
                            <img src="{{ $base64DO }}" style="max-width: 90%; max-height: 250px; object-fit: contain; border: 1px solid #ddd; padding: 2px;">
                        @else
                            <div style="color: red; font-style: italic; font-size: 10px; padding: 20px 0;">
                                [ File gambar tidak valid di Storage Lokal ]<br>
                                <span style="font-size: 8px; color: gray;">{{ $pathDO }}</span>
                            </div>
                        @endif
                        
                    </td>
                    
                    @php $imgCount++; @endphp
                    
                    @if($imgCount % 2 == 0)
                        </tr><tr>
                    @endif
                    
                @endif
            @endforeach
        @endforeach
        
        @if($imgCount % 2 != 0)
            <td style="width: 50%; border: 1px dashed #ccc;"></td>
        @endif
        </tr>
    </table>

</div>
</div> <style>
/* Style Base Layout Area */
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
.printable-invoice .rekap-table th, 
.printable-invoice .rekap-table td,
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
.printable-invoice .valign-middle { vertical-align: middle; }
.page-break { display: none; margin: 30px 0; border-top: 2px dashed #ccc; }

/* OVERRIDE KETIKA DI PRINTER / SIMPAN PDF */
@media print {
    @page {
        margin: 5mm; /* Memberikan sedikit ruang aman agar tak terpotong mesin printer asli */
        size: A4 portrait;
    }

    body { background-color: #fff; margin: 0; padding: 0; }
    
    /* Menyembunyikan Navbar dan Footer Bawaan App Layout */
    nav, header, footer, .d-print-none, .sidebar, aside { display: none !important; }

    /* Bypass semua pembatasan lebar dan flex dari Bootstrap (Container & Grid) */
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
        position: absolute; /* Posisikan Absolute dari Pojok Kertas Kiri Atas */
        left: 0;
        top: 0;
        width: 100% !important;
        max-width: window.innerWidth !important;
        padding: 0 !important;
        margin: 0 !important;
        box-shadow: none !important;
        border: none !important;
    }
    
    /* Memastikan tabel meregang ke batas kanan */
    .printable-invoice table {
        width: 100% !important;
        table-layout: fixed;
    }
    
    /* Activekan page break */
    .page-break { display: block; page-break-after: always; height: 1px; border: none; margin:0; }
    tr { page-break-inside: avoid; }
    
    /* Reset warna Background untuk Printer */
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

@endsection