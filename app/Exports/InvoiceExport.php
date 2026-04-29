<?php

namespace App\Exports;

use App\Models\Invoice;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use Illuminate\Support\Collection;

// ==========================================
// CLASS UTAMA: Orchestrator Multi-Sheet
// ==========================================
class InvoiceExport implements WithMultipleSheets
{
    protected Invoice $invoice;
    protected bool $isUG;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
        $this->isUG = str_contains(strtolower($invoice->jenisJasa->nama_js ?? ''), 'ug')
                   || str_contains(strtolower($invoice->jenisJasa->nama_js ?? ''), 'upah gendong');
    }

    public function sheets(): array
    {
        $sheets = [
            new InvoiceMainSheet($this->invoice, $this->isUG),
        ];

        // Sheet rekap per lokasi
        $groupedTrips = $this->invoice->trips
            ->groupBy(fn($t) => mb_strtoupper($t->proyekLokasi->lokasiProyek->nama_lokasi ?? 'TIDAK DIKETAHUI'))
            ->map(fn($trips) => $trips->sortBy([['tanggal_bongkar', 'asc'], ['plat_nomor', 'asc']])->values());

        foreach ($groupedTrips as $lokasi => $trips) {
            $sheets[] = new InvoiceRekapSheet($this->invoice, $lokasi, $trips, $this->isUG);
        }

        return $sheets;
    }
}

// ==========================================
// Helper: Fungsi Terbilang
// ==========================================
function terbilangExcel(float $angka): string
{
    $angka = abs($angka);
    $baca = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];
    if ($angka < 12)        return " " . $baca[(int)$angka];
    if ($angka < 20)        return terbilangExcel($angka - 10) . " Belas";
    if ($angka < 100)       return terbilangExcel(floor($angka / 10)) . " Puluh" . terbilangExcel(fmod($angka, 10));
    if ($angka < 200)       return " Seratus" . terbilangExcel($angka - 100);
    if ($angka < 1000)      return terbilangExcel(floor($angka / 100)) . " Ratus" . terbilangExcel(fmod($angka, 100));
    if ($angka < 2000)      return " Seribu" . terbilangExcel($angka - 1000);
    if ($angka < 1000000)   return terbilangExcel(floor($angka / 1000)) . " Ribu" . terbilangExcel(fmod($angka, 1000));
    if ($angka < 1000000000) return terbilangExcel(floor($angka / 1000000)) . " Juta" . terbilangExcel(fmod($angka, 1000000));
    return terbilangExcel(floor($angka / 1000000000)) . " Milyar" . terbilangExcel(fmod($angka, 1000000000));
}

// ============================================================
// SHEET 1: Invoice Utama — semuanya ditulis lewat AfterSheet
// ============================================================
class InvoiceMainSheet implements WithTitle, WithColumnWidths, WithEvents
{
    protected Invoice $invoice;
    protected bool $isUG;

    public function __construct(Invoice $invoice, bool $isUG)
    {
        $this->invoice = $invoice;
        $this->isUG    = $isUG;
    }

    public function title(): string { return 'INVOICE'; }

    public function columnWidths(): array
    {
        return ['A' => 6, 'B' => 20, 'C' => 25, 'D' => 15, 'E' => 13, 'F' => 14, 'G' => 18, 'H' => 18];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $ws      = $event->sheet->getDelegate();
                $invoice = $this->invoice;
                $owner   = $invoice->owner;

                /* ---- JUDUL ---- */
                $ws->mergeCells('A1:H1');
                $ws->setCellValue('A1', 'INVOICE');
                $ws->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 16],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $ws->getRowDimension(1)->setRowHeight(28);

                /* ---- INFO KEPADA / NOMOR / PEMASOK / TANGGAL ---- */
                $ws->setCellValue('A2', 'Kepada');
                $ws->setCellValue('B2', ': ' . mb_strtoupper($invoice->proyek->nama_proyek ?? ''));
                $ws->setCellValue('E2', 'Nomor');
                $ws->setCellValue('F2', ': ' . $invoice->nama_invoice);

                $ws->setCellValue('A3', 'Pemasok');
                $ws->setCellValue('B3', ': ' . strtoupper($owner->nama ?? ''));
                $ws->setCellValue('E3', 'Tanggal');
                $ws->setCellValue('F3', ': ' . Carbon::parse($invoice->tanggal_invoice)->locale('id')->translatedFormat('d F Y'));

                $ws->getStyle('A2:A3')->getFont()->setBold(true);
                $ws->getStyle('E2:E3')->getFont()->setBold(true);
                $ws->mergeCells('F2:H2');
                $ws->mergeCells('F3:H3');
                $ws->mergeCells('B2:D2');
                $ws->mergeCells('B3:D3');


                $ws->mergeCells('A4:H4');
                $ws->setCellValue('A4', 'Mohon dibayarkan sesuai dengan rincian berikut:');
                $ws->getStyle('A4')->getFont()->setItalic(true);
                $ws->getRowDimension(4)->setRowHeight(18);

                /* ---- HEADER TABEL (Row 5) ---- */
                $headings = ['NO', "TGL MUAT &\nBONGKAR", 'STA / LOKASI', 'MATERIAL', 'RITASE', 'VOL (M3)', 'HARGA (Rp)', 'NILAI PO (Rp)'];
                $cols     = range('A', 'H');
                foreach ($cols as $i => $col) {
                    $ws->setCellValue($col . '5', $headings[$i]);
                }
                $ws->getStyle('A5:H5')->applyFromArray([
                    'font'      => ['bold' => true],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D9E1F2']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                ]);
                $ws->getRowDimension(5)->setRowHeight(20);

                /* ---- DATA TABEL (mulai Row 6) ---- */
                $summary = $invoice->trips
                    ->sortBy(fn($t) => Carbon::parse($t->tanggal_bongkar)->timestamp)
                    ->groupBy(fn($t) =>
                        Carbon::parse($t->tanggal_muat)->format('Y-m-d')
                        . '|' . Carbon::parse($t->tanggal_bongkar)->format('Y-m-d')
                        . '|' . $t->proyek_lokasi_id
                    );

                $row      = 6;
                $no       = 1;
                $lastDateCombo = null;

                foreach ($summary as $groupKey => $items) {
                    $currentDateCombo = Carbon::parse($items->first()->tanggal_muat)->format('Y-m-d') . '|' . Carbon::parse($items->first()->tanggal_bongkar)->format('Y-m-d');
                    $displayDate = ($currentDateCombo !== $lastDateCombo)
                        ? Carbon::parse($items->first()->tanggal_muat)->format('d/m/Y') . "\n" . Carbon::parse($items->first()->tanggal_bongkar)->format('d/m/Y')
                        : '';
                    $lastDateCombo = $currentDateCombo;

                    $material = $this->isUG
                        ? 'UG - ' . ($items->pluck('lokasiKuari.nama_lokasi')->filter()->unique()->implode(', ') ?: '-')
                        : 'CBM';

                    $ws->setCellValue("A{$row}", $no++);
                    $ws->setCellValue("B{$row}", $displayDate);
                    $ws->setCellValue("C{$row}", $items->first()->proyekLokasi->lokasiProyek->nama_lokasi ?? '-');
                    $ws->setCellValue("D{$row}", $material);
                    $ws->setCellValue("E{$row}", $items->count() . ' Rit');
                    $ws->setCellValue("F{$row}", $items->sum('volume'));
                    $ws->setCellValue("G{$row}", $items->first()->harga_trip);
                    $ws->setCellValue("H{$row}", $items->sum('total_harga'));

                    $ws->getStyle("F{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
                    $ws->getStyle("G{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0');
                    $ws->getStyle("H{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0');
                    $ws->getStyle("A{$row}:F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $ws->getStyle("G{$row}:H{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $ws->getStyle("B{$row}")->getAlignment()->setWrapText(true);
                    $ws->getRowDimension($row)->setRowHeight(30);

                    $row++;
                }

                /* ---- BARIS TOTAL & POTONGAN MATERIAL ---- */
                if ($invoice->is_potong_material) {
                    // 1. Baris Kotor
                    $ws->mergeCells("A{$row}:D{$row}");
                    $ws->setCellValue("A{$row}", 'TOTAL HARGA KOTOR');
                    $ws->setCellValue("E{$row}", $invoice->trips->count() . ' Rit');
                    $ws->setCellValue("F{$row}", $invoice->total_kubikasi);
                    $ws->setCellValue("H{$row}", $invoice->total_harga + $invoice->total_potongan);
                    
                    $ws->getStyle("A{$row}:H{$row}")->getFont()->setBold(true);
                    $ws->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $ws->getStyle("F{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
                    $ws->getStyle("H{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0');
                    $ws->getRowDimension($row)->setRowHeight(18);
                    $row++;

                    // 2. Baris Potongan Material
                    $ws->mergeCells("A{$row}:G{$row}");
                    $ws->setCellValue("A{$row}", 'POTONGAN MATERIAL');
                    $ws->setCellValue("H{$row}", -1 * $invoice->total_potongan); // Jadikan minus
                    
                    $ws->getStyle("A{$row}:H{$row}")->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['rgb' => 'FF0000']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]
                    ]);
                    $ws->getStyle("H{$row}")->getNumberFormat()->setFormatCode('"-Rp "#,##0');
                    $ws->getRowDimension($row)->setRowHeight(18);
                    $row++;

                    // 3. Baris Bersih (Net)
                    $totalRow = $row;
                    $ws->mergeCells("A{$totalRow}:G{$totalRow}");
                    $ws->setCellValue("A{$totalRow}", 'TOTAL NILAI PO (BERSIH)');
                    $ws->setCellValue("H{$totalRow}", $invoice->total_harga);

                    $ws->getStyle("A{$totalRow}:H{$totalRow}")->applyFromArray([
                        'font' => ['bold' => true],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F2F2F2']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                    ]);
                    $ws->getStyle("H{$totalRow}")->getNumberFormat()->setFormatCode('"Rp "#,##0');
                    $ws->getRowDimension($totalRow)->setRowHeight(18);
                    
                } else {
                    // Logika Normal (Tanpa Potongan)
                    $totalRow = $row;
                    $ws->mergeCells("A{$totalRow}:D{$totalRow}");
                    $ws->setCellValue("A{$totalRow}", 'TOTAL NILAI PO');
                    $ws->setCellValue("E{$totalRow}", $invoice->trips->count() . ' Rit');
                    $ws->setCellValue("F{$totalRow}", $invoice->total_kubikasi);
                    $ws->setCellValue("H{$totalRow}", $invoice->total_harga);
                    
                    $ws->getStyle("F{$totalRow}")->getNumberFormat()->setFormatCode('#,##0.00');
                    $ws->getStyle("H{$totalRow}")->getNumberFormat()->setFormatCode('"Rp "#,##0');
                    $ws->getStyle("A{$totalRow}:H{$totalRow}")->applyFromArray([
                        'font'      => ['bold' => true],
                        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F2F2F2']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    ]);
                    $ws->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $ws->getStyle("H{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $ws->getRowDimension($totalRow)->setRowHeight(18);
                }

                /* ---- BORDER SELURUH TABEL (header + data + total) ---- */
                $ws->getStyle("A5:H{$totalRow}")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                ]);

                /* ---- TERBILANG ---- */
                $terbilangRow = $totalRow + 2;
                $ws->mergeCells("A{$terbilangRow}:H{$terbilangRow}");
                $terbilangText = 'TERBILANG: # ' . mb_strtoupper(trim(terbilangExcel((float)$invoice->total_harga))) . ' RUPIAH #';
                $ws->setCellValue("A{$terbilangRow}", $terbilangText);
                $ws->getStyle("A{$terbilangRow}")->applyFromArray([
                    'font'      => ['bold' => true, 'italic' => true],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFFDE7']],
                    'borders'   => ['outline' => ['borderStyle' => Border::BORDER_DASHED]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'wrapText' => true],
                ]);
                $ws->getRowDimension($terbilangRow)->setRowHeight(22);

                /* ---- INFO BANK ---- */
                $bankRow = $terbilangRow + 2;
                $ws->mergeCells("A{$bankRow}:D{$bankRow}");
                $ws->setCellValue("A{$bankRow}", 'Pembayaran dapat ditransfer melalui:');
                $ws->getStyle("A{$bankRow}")->getFont()->setBold(true);

                $ws->setCellValue('A' . ($bankRow + 1), 'Bank        : ' . ($owner->nama_bank ?? '...'));
                $ws->setCellValue('A' . ($bankRow + 2), 'No. Rekening: ' . ($owner->no_rek ?? '...'));
                $ws->setCellValue('A' . ($bankRow + 3), 'Atas Nama   : ' . ($owner->atas_nama ?? '...'));
                $ws->mergeCells('A' . ($bankRow + 1) . ':D' . ($bankRow + 1));
                $ws->mergeCells('A' . ($bankRow + 2) . ':D' . ($bankRow + 2));
                $ws->mergeCells('A' . ($bankRow + 3) . ':D' . ($bankRow + 3));

                /* ---- TTD ---- */
                $ws->mergeCells("F{$bankRow}:H{$bankRow}");
                $ws->setCellValue("F{$bankRow}",
                    Carbon::parse($invoice->tanggal_invoice)->locale('id')->translatedFormat('d F Y'));
                $ws->mergeCells('F' . ($bankRow + 1) . ':H' . ($bankRow + 1));
                $ws->setCellValue('F' . ($bankRow + 1), 'Hormat kami,');
                $ttdNameRow = $bankRow + 5;
                $ws->mergeCells("F{$ttdNameRow}:H{$ttdNameRow}");
                $ws->setCellValue("F{$ttdNameRow}", strtoupper($invoice->nama_ttd ?: ($owner->nama ?? 'Pimpinan Perusahaan')));
                $ws->getStyle("F{$ttdNameRow}")->getFont()->setBold(true);

                // Center alignment kolom F-H untuk area TTD
                $ws->getStyle("F{$bankRow}:H{$ttdNameRow}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Row heights area bank
                for ($r = $bankRow; $r <= $ttdNameRow; $r++) {
                    $ws->getRowDimension($r)->setRowHeight(17);
                }
            },
        ];
    }
}

// ============================================================
// SHEET REKAP Per Lokasi — semuanya ditulis lewat AfterSheet
// ============================================================
class InvoiceRekapSheet implements WithTitle, WithColumnWidths, WithEvents
{
    protected Invoice   $invoice;
    protected string    $lokasi;
    protected Collection $trips;
    protected bool      $isUG;

    public function __construct(Invoice $invoice, string $lokasi, Collection $trips, bool $isUG)
    {
        $this->invoice = $invoice;
        $this->lokasi  = $lokasi;
        $this->trips   = $trips;
        $this->isUG    = $isUG;
    }

    public function title(): string
    {
        $safe = preg_replace('/[\/\\\?\*\[\]:\'\"]/u', '', $this->lokasi);
        return mb_substr('REKAP ' . $safe, 0, 31);
    }

    public function columnWidths(): array
    {
        if ($this->isUG) {
            return ['A' => 5, 'B' => 28, 'C' => 18, 'D' => 22, 'E' => 15];
        }
        return ['A' => 5, 'B' => 28, 'C' => 15, 'D' => 18, 'E' => 20, 'F' => 15, 'G' => 18];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $ws      = $event->sheet->getDelegate();
                $invoice = $this->invoice;
                $owner   = $invoice->owner;
                $lastCol = $this->isUG ? 'E' : 'G';
                $colCount = $this->isUG ? 5 : 7;

                /* ---- JUDUL (Row 1-2) ---- */
                $ws->mergeCells("A1:{$lastCol}1");
                $title = $this->isUG
                    ? 'REKAP UPAH GENDONG'
                    : 'REKAP PENGIRIMAN CBM KE ' . strtoupper($invoice->proyek->nama_proyek ?? '');
                $ws->setCellValue('A1', $title);
                $ws->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 13],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $ws->getRowDimension(1)->setRowHeight(24);

                $ws->mergeCells("A2:{$lastCol}2");
                $ws->setCellValue('A2', 'PENGIRIM: ' . strtoupper($owner->nama ?? '') . '   |   LOKASI BONGKARAN: ' . $this->lokasi);
                $ws->getStyle('A2')->applyFromArray([
                    'font'      => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $ws->getRowDimension(2)->setRowHeight(18);

                /* ---- HEADER TABEL (Row 3) ---- */
                if ($this->isUG) {
                    $headings = ['NO', "TGL MUAT &\nBONGKAR", 'PLAT NOMOR', 'MUAT (KUARI)', 'VOLUME (M3)'];
                } else {
                    $headings = ['NO', "TGL MUAT &\nBONGKAR", 'JENIS', 'PLAT NOMOR', 'KET (KUARI)', 'VOLUME (M3)', 'TOTAL VOL/HARI'];
                }
                $cols = range('A', $lastCol);
                foreach ($cols as $i => $col) {
                    $ws->setCellValue($col . '3', $headings[$i] ?? '');
                }
                $ws->getStyle("A3:{$lastCol}3")->applyFromArray([
                    'font'      => ['bold' => true, 'color' => ['rgb' => '000000']],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '00B0F0']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                ]);
                $ws->getRowDimension(3)->setRowHeight(20);

                /* ---- DATA (mulai Row 4) ---- */
                $row = 4;

                if ($this->isUG) {
                    $no = 1;
                    foreach ($this->trips as $trip) {
                        $ws->setCellValue("A{$row}", $no++);
                        $ws->setCellValue("B{$row}", Carbon::parse($trip->tanggal_muat)->format('d/m/y') . "\n" . Carbon::parse($trip->tanggal_bongkar)->locale('id')->translatedFormat('d M Y'));
                        $ws->setCellValue("C{$row}", $trip->plat_nomor);
                        $ws->setCellValue("D{$row}", $trip->lokasiKuari->nama_lokasi ?? '-');
                        $ws->setCellValue("E{$row}", $trip->volume);
                        $ws->getStyle("B{$row}")->getAlignment()->setWrapText(true);
                        $ws->getStyle("E{$row}")->getNumberFormat()->setFormatCode('#,##0.000');
                        $ws->getRowDimension($row)->setRowHeight(30);
                        $row++;
                    }
                    /* Baris Total UG */
                    $ws->mergeCells("A{$row}:D{$row}");
                    $ws->setCellValue("A{$row}", 'TOTAL VOLUME REKAP: ' . $this->lokasi);
                    $ws->setCellValue("E{$row}", $this->trips->sum('volume'));
                    $ws->getStyle("E{$row}")->getNumberFormat()->setFormatCode('#,##0.000');
                } else {
                    // CBM: kelompokkan per tanggal muat & bongkar
                    $tripsByDate = $this->trips->groupBy(fn($t) => Carbon::parse($t->tanggal_muat)->format('Y-m-d') . '|' . Carbon::parse($t->tanggal_bongkar)->format('Y-m-d'));
                    foreach ($tripsByDate as $tanggalCombo => $dailyTrips) {
                        $dailyVolume = $dailyTrips->sum('volume');
                        $isFirst     = true;
                        $innerNo     = 1;
                        foreach ($dailyTrips as $trip) {
                            $ws->setCellValue("A{$row}", $innerNo++);
                            $ws->setCellValue("B{$row}", $isFirst
                                ? Carbon::parse($trip->tanggal_muat)->format('d/m/y') . "\n" . Carbon::parse($trip->tanggal_bongkar)->locale('id')->translatedFormat('d M Y')
                                : '');
                            $ws->getStyle("B{$row}")->getAlignment()->setWrapText(true);
                            $ws->getRowDimension($row)->setRowHeight( $isFirst ? 30 : 17 );
                            $ws->setCellValue("C{$row}", 'DT');
                            $ws->setCellValue("D{$row}", $trip->plat_nomor);
                            $ws->setCellValue("E{$row}", $trip->lokasiKuari->nama_lokasi ?? '-');
                            $ws->setCellValue("F{$row}", $trip->volume);
                            // Kolom G: total volume harian hanya di baris pertama
                            $ws->setCellValue("G{$row}", $isFirst ? $dailyVolume : '');

                            $ws->getStyle("F{$row}")->getNumberFormat()->setFormatCode('#,##0.000');
                            if ($isFirst) {
                                $ws->getStyle("G{$row}")->getNumberFormat()->setFormatCode('#,##0.000');
                                $ws->getStyle("G{$row}")->getFont()->setBold(true);
                            }
                            $ws->getRowDimension($row)->setRowHeight(17);
                            $isFirst = false;
                            $row++;
                        }
                    }
                    /* Baris Total CBM */
                    $ws->mergeCells("A{$row}:E{$row}");
                    $ws->setCellValue("A{$row}", 'TOTAL VOLUME');
                    $ws->setCellValue("F{$row}", $this->trips->sum('volume'));
                    $ws->setCellValue("G{$row}", $this->trips->sum('volume'));
                    $ws->getStyle("F{$row}:G{$row}")->getNumberFormat()->setFormatCode('#,##0.000');
                }

                /* Styling baris total */
                $ws->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
                    'font'      => ['bold' => true],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F2F2F2']],
                ]);
                $ws->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $ws->getRowDimension($row)->setRowHeight(18);

                /* ---- BORDER semua baris data ---- */
                $ws->getStyle("A3:{$lastCol}{$row}")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                ]);

                /* ---- Alignment center untuk seluruh data ---- */
                $ws->getStyle("A4:{$lastCol}{$row}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);
            },
        ];
    }
}