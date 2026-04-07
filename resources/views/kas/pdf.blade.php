<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kas LogistikPro - {{ \Carbon\Carbon::now()->format('d M Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
        }
        .header p {
            margin: 0;
            color: #666;
        }
        .summary-box {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            background: #f8f9fa;
            padding: 15px;
            border: 1px solid #ddd;
        }
        .summary-item {
            text-align: center;
            width: 30%;
        }
        .summary-item strong {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            color: #666;
            margin-bottom: 5px;
        }
        .summary-item span {
            font-size: 16px;
            font-weight: bold;
        }
        .text-success { color: #198754; }
        .text-danger { color: #dc3545; }
        .text-primary { color: #0d6efd; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
            text-align: left;
            -webkit-print-color-adjust: exact;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge {
            padding: 3px 6px;
            font-size: 10px;
            border-radius: 3px;
            color: white;
            display: inline-block;
        }
        .bg-success { background-color: #198754 !important; -webkit-print-color-adjust: exact;}
        .bg-danger { background-color: #dc3545 !important; -webkit-print-color-adjust: exact;}
        
        @media print {
            body { padding: 0; }
            button { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    
    <div style="text-align: right; margin-bottom: 15px;">
        <button onclick="window.print()" style="padding: 8px 15px; background: #0d6efd; color: white; border: none; cursor: pointer; border-radius: 4px; font-weight: bold;">🖨️ Cetak / Simpan PDF</button>
    </div>

    <div class="header">
        <h2>LAPORAN BUKU KAS UTAMA - LOGISTIKPRO</h2>
        <p>Cetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
        @if(request('start_date') && request('end_date'))
            <p><strong>Periode:</strong> {{ \Carbon\Carbon::parse(request('start_date'))->format('d F Y') }} s/d {{ \Carbon\Carbon::parse(request('end_date'))->format('d F Y') }}</p>
        @endif
    </div>

    <div class="summary-box">
        <div class="summary-item" style="color: #6c757d;">
            <strong>Saldo Awal</strong>
            <span>Rp {{ number_format($saldoAwal, 0, ',', '.') }}</span>
        </div>
        <div class="summary-item text-success">
            <strong>Pemasukan (Periode)</strong>
            <span>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</span>
        </div>
        <div class="summary-item text-danger">
            <strong>Pengeluaran (Periode)</strong>
            <span>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
        </div>
        <div class="summary-item text-primary">
            <strong>Saldo Akhir</strong>
            <span>Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="12%" class="text-center">Tanggal</th>
                <th width="10%" class="text-center">Jenis</th>
                <th width="20%">Sumber / Tujuan</th>
                <th width="30%">Keterangan</th>
                <th width="15%" class="text-right">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kas as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                <td class="text-center">
                    @if($item->jenis == 'masuk')
                        <span class="badge bg-success">Masuk</span>
                    @else
                        <span class="badge bg-danger">Keluar</span>
                    @endif
                </td>
                <td>
                    @if($item->jenis == 'masuk' && $item->proyek)
                        Proyek: {{ $item->proyek->nama_proyek }}
                    @elseif($item->jenis == 'keluar' && $item->lokasiKuari)
                        Kuari: {{ $item->lokasiKuari->nama_lokasi }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $item->keterangan }}</td>
                <td class="text-right">{{ number_format($item->nominal, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center" style="padding: 20px;">Tidak ada transaksi pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
