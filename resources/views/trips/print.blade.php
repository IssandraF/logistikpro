<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Trip</title>
    <!-- MDB CSS for styling -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            background-color: #fff;
            padding: 20px;
        }
        .text-center { text-align: center !important; }
        .text-end { text-align: right !important; }
        .fw-bold { font-weight: bold !important; }
        table {
            width: 100%;
            margin-bottom: 1rem;
            color: #212529;
            border-collapse: collapse;
        }
        table th, table td {
            padding: 0.5rem;
            vertical-align: middle;
            border: 1px solid #dee2e6;
        }
        table thead th {
            vertical-align: bottom;
            border-bottom: 2px solid #dee2e6;
            background-color: #f8f9fa;
        }
        @media print {
            @page {
                size: A4 portrait;
                margin: 0.6cm;
            }
            body { padding: 0; }
            .no-print { display: none !important; }
        }
        .header {
            margin-bottom: 20px;
            text-align: center;
        }
        .header h3 {
            margin-bottom: 5px;
            font-size: 18px;
            font-weight: bold;
        }
        .header p {
            margin: 0;
            font-size: 14px;
        }
        .table-auto {
            width: auto;
        }
        .total-row th {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>

    @php
        $groupedByProyek = $trips->groupBy(function($trip) {
            return $trip->proyekLokasi->proyek->nama_proyek ?? 'Tidak Diketahui';
        })->sortKeys();
    @endphp

    @forelse($groupedByProyek as $namaProyek => $tripsProyek)
    <div style="{{ !$loop->last ? 'page-break-after: always;' : '' }}">
        <div class="header">
            <h3>Laporan Rekapitulasi Trip</h3>
            <p class="fw-bold mb-0" style="font-size: 15px;">Proyek: {{ $namaProyek }}</p>
            @if(request('start_date') && request('end_date'))
                @if(request('start_date') == request('end_date'))
                    <p class="mb-0" style="font-size: 14px;">Tanggal Bongkar: {{ \Carbon\Carbon::parse(request('start_date'))->translatedFormat('d F Y') }}</p>
                @else
                    <p class="mb-0" style="font-size: 14px;">Periode Bongkar: {{ \Carbon\Carbon::parse(request('start_date'))->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse(request('end_date'))->translatedFormat('d F Y') }}</p>
                @endif
            @elseif(isset($tripsProyek) && count($tripsProyek) > 0)
                @php
                    $minDate = $tripsProyek->min('tanggal_bongkar');
                    $maxDate = $tripsProyek->max('tanggal_bongkar');
                @endphp
                @if($minDate == $maxDate)
                    <p class="mb-0" style="font-size: 14px;">Tanggal Bongkar: {{ \Carbon\Carbon::parse($minDate)->translatedFormat('d F Y') }}</p>
                @else
                    <p class="mb-0" style="font-size: 14px;">Periode Bongkar: {{ \Carbon\Carbon::parse($minDate)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($maxDate)->translatedFormat('d F Y') }}</p>
                @endif
            @endif

            @if(isset($selectedLokasi) && $selectedLokasi)
                <p class="mb-0" style="font-size: 14px;">Filter Lokasi: {{ $selectedLokasi->nama_lokasi }}</p>
            @endif
            @if(isset($selectedKuari) && $selectedKuari)
                <p class="mb-0" style="font-size: 14px;">Filter Kuari: {{ $selectedKuari->nama_lokasi }}</p>
            @endif
            @if(request('search'))
                <p class="mb-0" style="font-size: 14px;">Pencarian: "{{ request('search') }}"</p>
            @endif
        </div>

        @php
            $groupedByDate = $tripsProyek->groupBy('tanggal_bongkar')->sortKeys();
        @endphp

        <!-- 1. RINGKASAN PER TANGGAL -->
        <div style="margin-bottom: 20px;">
            <p class="fw-bold" style="font-size: 14px; margin-bottom: 10px;">Ringkasan Per Tanggal:</p>
            <table>
                <thead>
                    <tr>
                        <th class="text-center">Tanggal Bongkar</th>
                        <th class="text-center">Jumlah Rit</th>
                        <th class="text-center">Volume (m³)</th>
                        <th class="text-center">Total Harga (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($groupedByDate as $tanggal => $harian)
                    <tr>
                        <td class="text-center">{{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ $harian->count() }} Rit</td>
                        <td class="text-center">{{ number_format($harian->sum('volume'), 2, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($harian->sum('total_harga'), 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <th class="text-end fw-bold">TOTAL KESELURUHAN:</th>
                        <th class="text-center fw-bold">{{ $tripsProyek->count() }} Rit</th>
                        <th class="text-center fw-bold">{{ number_format($tripsProyek->sum('volume'), 2, ',', '.') }}</th>
                        <th class="text-end fw-bold">Rp {{ number_format($tripsProyek->sum('total_harga'), 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- 2. RINGKASAN TEMPAT MUAT -->
        <div style="margin-bottom: 20px; page-break-inside: avoid;">
            <p class="fw-bold" style="font-size: 14px; margin-bottom: 10px;">Ringkasan Tempat Muat (Kuari):</p>
            <table>
                <thead>
                    <tr>
                        <th class="text-center">Tempat Muat (Kuari)</th>
                        <th class="text-center">Tujuan / Lokasi Bongkar</th>
                        <th class="text-center">Harga / m³</th>
                        <th class="text-center">Jumlah Rit</th>
                        <th class="text-center">Total Volume</th>
                        <th class="text-center">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $rekapanKuari = $tripsProyek->groupBy(function($trip) {
                            return ($trip->lokasiKuari->nama_lokasi ?? 'Tidak Diketahui') . '|' . 
                                   ($trip->proyekLokasi->lokasiProyek->nama_lokasi ?? 'Tidak Diketahui') . '|' . 
                                   $trip->harga_trip;
                        })->sortKeys();
                    @endphp
                    @forelse($rekapanKuari as $key => $grup)
                    @php
                        $parts = explode('|', $key);
                        $nama_kuari = $parts[0] ?? '-';
                        $lokasi_bongkar = $parts[1] ?? '-';
                        $harga_trip = $parts[2] ?? 0;
                    @endphp
                    <tr>
                        <td>{{ $nama_kuari }}</td>
                        <td>{{ $lokasi_bongkar }}</td>
                        <td class="text-end">Rp {{ number_format((float)$harga_trip, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $grup->count() }} Rit</td>
                        <td class="text-center">{{ number_format($grup->sum('volume'), 2, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($grup->sum('total_harga'), 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data rekapan.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <th colspan="3" class="text-end fw-bold">TOTAL:</th>
                        <th class="text-center fw-bold">{{ $tripsProyek->count() }} Rit</th>
                        <th class="text-center fw-bold">{{ number_format($tripsProyek->sum('volume'), 2, ',', '.') }}</th>
                        <th class="text-end fw-bold">Rp {{ number_format($tripsProyek->sum('total_harga'), 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div style="margin-top: 30px; page-break-inside: avoid;">

            <!-- Bagian Tanda Tangan -->
            <div style="width: 100%; display: table; margin-top: 50px;">
                <div style="display: table-cell; text-align: center; width: 50%;">
                    <p style="margin-bottom: 80px;">Pengirim,</p>
                    <p class="fw-bold">
                        @if(request('nama_pengirim'))
                            <span style="text-decoration: underline;">{{ request('nama_pengirim') }}</span>
                        @else
                            ( ........................................ )
                        @endif
                    </p>
                </div>
                <div style="display: table-cell; text-align: center; width: 50%;">
                    <p style="margin-bottom: 80px;">Penerima,</p>
                    <p class="fw-bold">( ........................................ )</p>
                </div>
            </div>
        </div>

        <!-- 3. RINCIAN TRIP PER TANGGAL -->
        @foreach($groupedByDate as $tanggal => $harian)
            <div style="page-break-before: always; margin-bottom: 20px;">
                <div class="header">
                    <h3>Rincian Trip Per Tanggal</h3>
                    <p class="fw-bold mb-0" style="font-size: 15px;">Proyek: {{ $namaProyek }}</p>
                    <p class="fw-bold mb-0" style="font-size: 15px;">Tanggal Bongkar: {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</p>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <table>
                            <thead>
                                <tr style="background-color: #f8f9fa;">
                                    <th class="text-center" style="width: 5%;">No</th>
                                    <th class="text-center" style="width: 15%;">Tgl Muat</th>
                                    <th class="text-center" style="width: 20%;">Lokasi Bongkar</th>
                                    <th class="text-center" style="width: 20%;">Tempat Muat (Kuari)</th>
                                    <th class="text-center" style="width: 15%;">Plat Nomor</th>
                                    <th class="text-center" style="width: 10%;">Volume</th>
                                    <th class="text-center" style="width: 15%;">Total (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $nomor = 1; @endphp
                                @foreach($harian as $trip)
                                <tr>
                                    <td class="text-center">{{ $nomor++ }}</td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($trip->tanggal_muat)->format('d/m/Y') }}</td>
                                    <td class="text-center">{{ $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? '-' }}</td>
                                    <td class="text-center">{{ $trip->lokasiKuari->nama_lokasi ?? '-' }}</td>
                                    <td class="text-center fw-bold">{{ $trip->plat_nomor }}</td>
                                    <td class="text-center">{{ number_format($trip->volume, 2, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($trip->total_harga, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="total-row">
                                    <th colspan="5" class="text-end fw-bold">SUBTOTAL TANGGAL {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}:</th>
                                    <th class="text-center fw-bold">{{ number_format($harian->sum('volume'), 2, ',', '.') }}</th>
                                    <th class="text-end fw-bold">{{ number_format($harian->sum('total_harga'), 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
    @empty
    <div class="text-center" style="margin-top: 50px;">
        <p>Data tidak ditemukan pada periode/filter tersebut.</p>
    </div>
    @endforelse
</body>
</html>
