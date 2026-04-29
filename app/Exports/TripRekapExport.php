<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TripRekapExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $trips;
    protected $selectedProyek;
    protected $selectedLokasi;
    protected $selectedKuari;
    protected $search;

    public function __construct($trips, $selectedProyek = null, $selectedLokasi = null, $selectedKuari = null, $search = null)
    {
        $this->trips = $trips;
        $this->selectedProyek = $selectedProyek;
        $this->selectedLokasi = $selectedLokasi;
        $this->selectedKuari = $selectedKuari;
        $this->search = $search;
    }

    public function view(): View
    {
        return view('trips.excel_rekap', [
            'trips' => $this->trips,
            'selectedProyek' => $this->selectedProyek,
            'selectedLokasi' => $this->selectedLokasi,
            'selectedKuari' => $this->selectedKuari,
            'search' => $this->search,
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
        ];
    }
}
