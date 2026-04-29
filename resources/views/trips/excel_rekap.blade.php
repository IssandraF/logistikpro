<table>
    @php
        $groupedTrips = $trips->groupBy(function($trip) {
            return $trip->tanggal_bongkar;
        })->sortKeys();
    @endphp

    @forelse($groupedTrips as $tanggal => $harian)
    <!-- Header Bagian -->
    <tr>
        <th colspan="9" style="font-size: 14px; font-weight: bold;">Laporan Rekapitulasi Trip</th>
    </tr>
    <tr>
        <td colspan="9" style="font-weight: bold;">Tanggal Bongkar: {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</td>
    </tr>
    @if(isset($selectedProyek) && $selectedProyek)
        <tr>
            <td colspan="9">Proyek: {{ $selectedProyek->nama_proyek }}</td>
        </tr>
    @endif
    @if(isset($selectedLokasi) && $selectedLokasi)
        <tr>
            <td colspan="9">Lokasi Proyek: {{ $selectedLokasi->nama_lokasi }}</td>
        </tr>
    @endif
    @if(isset($selectedKuari) && $selectedKuari)
        <tr>
            <td colspan="9">Asal Kuari: {{ $selectedKuari->nama_lokasi }}</td>
        </tr>
    @endif
    @if($search)
        <tr>
            <td colspan="9">Pencarian: "{{ $search }}"</td>
        </tr>
    @endif
    <tr>
        <td colspan="9"></td> <!-- Empty row for spacing -->
    </tr>

    <!-- Tabel Data Trip -->
    <thead>
        <tr>
            <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;">No</th>
            <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;">Tgl Muat</th>
            <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;">Tgl Bongkar</th>
            <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;">Proyek</th>
            <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;">Lokasi</th>
            <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;">Kuari</th>
            <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;">Plat Nomor</th>
            <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;">Volume</th>
            <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;">Total (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($harian as $trip)
        <tr>
            <td style="text-align: center;">{{ $loop->iteration }}</td>
            <td style="text-align: center;">{{ \Carbon\Carbon::parse($trip->tanggal_muat)->format('d/m/Y') }}</td>
            <td style="text-align: center;">{{ \Carbon\Carbon::parse($trip->tanggal_bongkar)->format('d/m/Y') }}</td>
            <td>{{ $trip->proyekLokasi->proyek->nama_proyek }}</td>
            <td>{{ $trip->proyekLokasi->lokasiProyek->nama_lokasi }}</td>
            <td>{{ $trip->lokasiKuari->nama_lokasi }}</td>
            <td style="font-weight: bold; text-align: center;">{{ $trip->plat_nomor }}</td>
            <td style="text-align: center;" data-format="0.00">{{ $trip->volume }}</td>
            <td style="text-align: right;" data-format="#,##0">{{ $trip->total_harga }}</td>
        </tr>
        @endforeach
    </tbody>
    
    <!-- Total Harian -->
    <tr>
        <th colspan="7" style="text-align: right; font-weight: bold; background-color: #f8f9fa;">TOTAL HARIAN</th>
        <th style="text-align: center; font-weight: bold; background-color: #f8f9fa;" data-format="0.00">{{ $harian->sum('volume') }}</th>
        <th style="text-align: right; font-weight: bold; background-color: #f8f9fa;" data-format="#,##0">{{ $harian->sum('total_harga') }}</th>
    </tr>
    
    <tr>
        <td colspan="9"></td> <!-- Empty row for spacing -->
    </tr>

    <!-- Ringkasan Ritase -->
    <tr>
        <td colspan="9" style="font-weight: bold;">Ringkasan Ritase Per Kuari ({{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}):</td>
    </tr>
    <tr>
        <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;" colspan="2">Asal Kuari</th>
        <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;" colspan="2">Harga / m³</th>
        <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;" colspan="2">Jumlah Rit</th>
        <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;" colspan="2">Total Volume</th>
        <th style="font-weight: bold; text-align: center; background-color: #f8f9fa;">Total Harga</th>
    </tr>
    @php
        $rekapanKuari = $harian->groupBy(function($trip) {
            return ($trip->lokasiKuari->nama_lokasi ?? 'Tidak Diketahui') . '|' . $trip->harga_trip;
        });
    @endphp
    @forelse($rekapanKuari as $key => $grup)
    @php
        $parts = explode('|', $key);
        $nama_kuari = $parts[0];
        $harga_trip = $parts[1] ?? 0;
    @endphp
    <tr>
        <td colspan="2">{{ $nama_kuari }}</td>
        <td colspan="2" style="text-align: right;" data-format="#,##0">{{ $harga_trip }}</td>
        <td colspan="2" style="text-align: center;">{{ $grup->count() }} Rit</td>
        <td colspan="2" style="text-align: center;" data-format="0.00">{{ $grup->sum('volume') }}</td>
        <td style="text-align: right;" data-format="#,##0">{{ $grup->sum('total_harga') }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="9" style="text-align: center;">Belum ada data kuari.</td>
    </tr>
    @endforelse
    <tr>
        <th colspan="4" style="text-align: right; font-weight: bold; background-color: #f8f9fa;">Grand Total Harian:</th>
        <th colspan="2" style="text-align: center; font-weight: bold; background-color: #f8f9fa;">{{ $harian->count() }} Rit</th>
        <th colspan="2" style="text-align: center; font-weight: bold; background-color: #f8f9fa;" data-format="0.00">{{ $harian->sum('volume') }}</th>
        <th style="text-align: right; font-weight: bold; background-color: #f8f9fa;" data-format="#,##0">{{ $harian->sum('total_harga') }}</th>
    </tr>

    <!-- Spacer between days -->
    <tr>
        <td colspan="9"></td>
    </tr>
    <tr>
        <td colspan="9"></td>
    </tr>
    @empty
    <tr>
        <td colspan="9" style="text-align: center;">Data tidak ditemukan pada periode/filter tersebut.</td>
    </tr>
    @endforelse
</table>
