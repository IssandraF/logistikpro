@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Slip Pembayaran & Gaji Vendor</h2>
        <a href="{{ route('slip-pembayarans.create') }}" class="btn btn-primary"><i class="bi bi-file-earmark-plus"></i> Buat Slip Baru (Payout)</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <form id="filterForm" action="{{ route('slip-pembayarans.index') }}" method="GET">
                <div class="row gx-2 gy-2 align-items-center">
                    <div class="col-12 col-md-4">
                        <select name="grup_mobil_id" class="form-select bg-transparent" onchange="document.getElementById('filterForm').submit()">
                            <option value="">-- Semua Vendor / Grup Mobil --</option>
                            @foreach($grups as $grup)
                                <option value="{{ $grup->id }}" {{ request('grup_mobil_id') == $grup->id ? 'selected' : '' }}>
                                    {{ $grup->nama_grup }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @if(request('grup_mobil_id'))
                    <div class="col-auto">
                        <a href="{{ route('slip-pembayarans.index') }}" class="btn btn-outline-danger" title="Reset Filter"><i class="bi bi-x-lg"></i></a>
                    </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No Slip</th>
                            <th class="text-center">Tanggal</th>
                            <th>Vendor / Grup Mobil</th>
                            <th class="text-end">Ongkos Trip</th>
                            <th class="text-end">Pot. Kasbon</th>
                            <th class="text-end">Net (Dibayar)</th>
                            <th class="text-center">Status</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($slips as $slip)
                        <tr>
                            <td class="fw-bold">{{ $slip->nomor_slip }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($slip->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $slip->grupMobil->nama_grup }}</td>
                            <td class="text-end">Rp {{ number_format($slip->total_trip_ongkos, 0, ',', '.') }}</td>
                            <td class="text-end text-danger">- Rp {{ number_format($slip->potongan_kasbon, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold text-success">Rp {{ number_format($slip->total_bersih_dibayar, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if($slip->status == 'lunas')
                                    <span class="badge bg-success">LUNAS</span>
                                @elseif($slip->status == 'draft')
                                    <span class="badge bg-warning text-dark"><i class="bi bi-clock-history"></i> DRAFT / BLM BAYAR</span>
                                @else
                                    <span class="badge bg-secondary">{{ strtoupper($slip->status) }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('slip-pembayarans.show', $slip->id) }}" class="btn btn-info btn-sm text-white" title="Lihat">
                                    <i class="bi bi-eye"></i> Rincian
                                </a>
                                @if($slip->status == 'draft')
                                    <a href="{{ route('slip-pembayarans.edit', $slip->id) }}" class="btn btn-warning btn-sm text-dark" title="Revisi Tagihan">
                                        <i class="bi bi-pencil-square"></i> Revisi
                                    </a>
                                @endif
                                <form action="{{ route('slip-pembayarans.destroy', $slip->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin HAPUS / BATALKAN Slip ini? \n\nTrip akan terlepas bebas statusnya. \nJika sudah lunas, Saldo Kasbon Vendor dan Pemasukan/Pengeluaran Kas akan disesuaikan otomatis.')" title="Batalkan">
                                        <i class="bi bi-x-circle"></i> Batal
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data slip pembayaran vendor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $slips->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
