@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kas Bon Vendor / Grup Mobil</h2>
        <a href="{{ route('kasbon-grups.create') }}" class="btn btn-primary"><i class="bi bi-cash"></i> Berikan Pinjaman (Kas Bon Baru)</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row mb-4">
        @foreach($pinjamans as $pinjaman)
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $pinjaman->grupMobil->nama_grup }}</h5>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Sisa Pinjaman:</span>
                        <strong class="text-danger">Rp {{ number_format($pinjaman->sisa_kasbon, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <h4 class="mb-3">Riwayat Transaksi & Mutasi Kas Bon</h4>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="10%" class="text-center">Tanggal</th>
                            <th>Grup Mobil</th>
                            <th class="text-center">Jenis Mutasi</th>
                            <th class="text-end">Nominal (Rp)</th>
                            <th>Pemberi (Owner)</th>
                            <th>Keterangan / Bukti</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mutasis as $mutasi)
                        <tr>
                            <td class="text-center">{{ \Carbon\Carbon::parse($mutasi->tanggal)->format('Y-m-d') }}</td>
                            <td>{{ $mutasi->grupMobil->nama_grup }}</td>
                            <td class="text-center">
                                @if($mutasi->jenis == 'pinjaman')
                                    <span class="badge bg-danger">Hutang Bertambah</span>
                                @elseif($mutasi->jenis == 'potongan')
                                    <span class="badge bg-success">Potongan Slip (Pelunasan)</span>
                                @else
                                    <span class="badge bg-primary">Pelunasan Cash</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold">{{ number_format($mutasi->nominal, 0, ',', '.') }}</td>
                            <td>{{ $mutasi->owner->nama ?? '-' }}</td>
                            <td>
                                {{ $mutasi->keterangan }}
                                @if($mutasi->slip_pembayaran_id)
                                    <br><small class="text-muted">Dari Slip: {{ $mutasi->slipPembayaran->nomor_slip }}</small>
                                @endif
                                @if($mutasi->bukti_transfer)
                                    <br><a href="{{ asset($mutasi->bukti_transfer) }}" target="_blank" class="badge bg-info text-dark text-decoration-none mt-1"><i class="bi bi-file-earmark-image"></i> Lihat Bukti</a>
                                @endif
                            </td>
                            <td class="text-center">
                                @if(!$mutasi->slip_pembayaran_id)
                                <form action="{{ route('kasbon-grups.destroy', $mutasi->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-warning btn-sm" onclick="return confirm('Batalkan transaksi riwayat (Salah Input)? Saldo induk otomatis disesuaikan.')" title="Batal Input">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                                @else
                                <span class="text-muted"><i class="bi bi-lock"></i></span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada riwayat transaksi kas bon.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $mutasis->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
