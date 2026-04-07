@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between mb-4 align-items-md-center">
        <h4 class="mb-2 mb-md-0">Daftar Invoice</h4>
        <a href="{{ route('invoices.create') }}" class="btn btn-primary w-95 w-md-auto">
            <i class="bi bi-plus-circle me-1"></i> Buat Invoice Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nomor Invoice</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Proyek</th>
                            <th class="text-center">Jenis Jasa</th>
                            <th class="text-center">Total Kubikasi</th>
                            <th class="text-center">Total Harga</th>
                            <th class="text-center">Status</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                            <tr>
                                <td class="text-center">{{ $loop->iteration + $invoices->firstItem() - 1 }}</td>
                                <td class="fw-bold align-middle">{{ $invoice->nama_invoice }}</td>
                                <td class="align-middle">{{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->format('d-m-Y') }}</td>
                                <td class="text-center">{{ $invoice->proyek->nama_proyek ?? '-' }}</td>
                                <td class="text-center">{{ $invoice->jenisJasa->nama_js ?? '-' }}</td>
                                <td class="text-end align-middle">{{ number_format($invoice->total_kubikasi, 2, ',', '.') }} m³</td>
                                <td class="text-end align-middle">Rp {{ number_format($invoice->total_harga, 0, ',', '.') }}</td>
                                <td class="text-center align-middle">
                                    <span class="badge 
                                        @if($invoice->status == 'draft') bg-secondary 
                                        @elseif($invoice->status == 'diajukan') bg-info 
                                        @elseif($invoice->status == 'disetujui') bg-primary 
                                        @elseif($invoice->status == 'ditagihkan') bg-warning text-dark
                                        @elseif($invoice->status == 'lunas') bg-success 
                                        @endif">
                                        {{ strtoupper($invoice->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-sm btn-info text-white" title="Lihat/Cetak">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-sm btn-warning text-dark" title="Edit / Tambah Kurang Trip">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST" class="d-inline" onsubmit="return confirm('YAKIN HAPUS / BATALKAN INVOICE INI?\n\nSemua Trip di dalamnya tidak akan terhapus, melainkan dikembalikan ke status BEBAS agar bisa dibuatkan Invoice ulang.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger text-white">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-3">Belum ada invoice yang dibuat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="mt-3">
        {{ $invoices->links() }}
    </div>
</div>
@endsection
