@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
        <h4 class="mb-3 mb-md-0">Data Kas</h4>
        <div class="d-flex flex-column flex-md-row gap-2">
            <a href="{{ route('kas.exportCsv', request()->query()) }}" class="btn btn-success w-95 w-md-auto">
                <i class="bi bi-file-earmark-excel"></i> Export CSV
            </a>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle w-100 h-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-printer"></i> Print PDF
                </button>
                <ul class="dropdown-menu">
                    <li><button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalPemasukan"><i class="bi bi-box-arrow-in-down text-success me-2"></i> Rekap Pemasukan</button></li>
                    <li><button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalPengeluaran"><i class="bi bi-box-arrow-up text-danger me-2"></i> Rekap Pengeluaran</button></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('kas.exportPdf', request()->query()) }}" target="_blank"><i class="bi bi-file-earmark-pdf me-2"></i> Buku Kas Umum (Semua)</a></li>
                </ul>
            </div>
            <a href="{{ route('kas.create') }}" class="btn btn-primary w-95 w-md-auto">
                <i class="bi bi-plus-lg"></i> Tambah Transaksi
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('kas.index') }}" method="GET" class="row gx-2 gy-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label">Mulai Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-12 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1 flex-md-grow-0"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('kas.index') }}" class="btn btn-secondary flex-grow-1 flex-md-grow-0"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-secondary text-white shadow-sm h-100">
                <div class="card-body">
                    <h6 class="card-title">Saldo Awal (Sebelum Filter)</h6>
                    <h4 class="mb-0">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white shadow-sm h-100">
                <div class="card-body">
                    <h6 class="card-title">Total Pemasukan (Periode)</h6>
                    <h4 class="mb-0">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white shadow-sm h-100">
                <div class="card-body">
                    <h6 class="card-title">Total Pengeluaran (Periode)</h6>
                    <h4 class="mb-0">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white shadow-sm h-100">
                <div class="card-body">
                    <h6 class="card-title">Saldo Akhir</h6>
                    <h4 class="mb-0">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="kasTable">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="12%" class="text-center">Tanggal</th>
                            <th width="10%" class="text-center">Jenis</th>
                            <th width="20%">Sumber / Tujuan</th>
                            <th width="25%">Keterangan</th>
                            <th width="15%" class="text-end">Nominal (Rp)</th>
                            <th width="13%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kas as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d') }}</td>
                            <td class="text-center">
                                @if($item->jenis == 'masuk')
                                    <span class="badge bg-success">Masuk</span>
                                @else
                                    <span class="badge bg-danger">Keluar</span>
                                @endif
                            </td>
                            <td>
                                @if($item->jenis == 'masuk' && $item->proyek)
                                    <strong>Proyek:</strong> {{ $item->proyek->nama_proyek }}
                                @elseif($item->jenis == 'keluar' && $item->lokasiKuari)
                                    <strong>Kuari:</strong> {{ $item->lokasiKuari->nama_lokasi }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $item->keterangan }}</td>
                            <td class="text-end fw-bold">{{ number_format($item->nominal, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <a href="{{ route('kas.edit', $item->id) }}" class="btn btn-warning btn-sm mb-1 mb-md-0" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('kas.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus transaksi ini?')" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $kas->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Pemasukan -->
<div class="modal fade" id="modalPemasukan" tabindex="-1" aria-labelledby="modalPemasukanLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalPemasukanLabel">Filter & Cetak Rekap Pemasukan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('kas.rekapPemasukanPdf') }}" method="GET" target="_blank">
      <div class="modal-body">
        <div class="form-group mb-3">
            <label class="form-label fw-bold">Pilih Proyek (Opsional)</label>
            <select name="proyek_id" class="form-select">
                <option value="">-- Semua Proyek --</option>
                @php $proyeks = \App\Models\Proyek::all(); @endphp
                @foreach($proyeks as $proyek)
                    <option value="{{ $proyek->id }}">{{ $proyek->nama_proyek }}</option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-6 mb-3">
                <label class="form-label">Mulai Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-6 mb-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
        </div>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <button type="submit" class="btn btn-success"><i class="bi bi-printer"></i> Cetak Rekap Pemasukan</button>
      </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Pengeluaran -->
<div class="modal fade" id="modalPengeluaran" tabindex="-1" aria-labelledby="modalPengeluaranLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalPengeluaranLabel">Filter & Cetak Rekap Pengeluaran</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('kas.rekapPengeluaranPdf') }}" method="GET" target="_blank">
      <div class="modal-body">
        <div class="form-group mb-3">
            <label class="form-label fw-bold">Pilih Kuari (Opsional)</label>
            <select name="lokasi_kuari_id" class="form-select">
                <option value="">-- Semua Kuari --</option>
                @php $kuaris = \App\Models\LokasiKuari::all(); @endphp
                @foreach($kuaris as $kuari)
                    <option value="{{ $kuari->id }}">{{ $kuari->nama_lokasi }}</option>
                @endforeach
            </select>
            <small class="text-muted">Biarkan kosong untuk melihat pengeluaran semua kuari dan pengeluaran kas lainnya.</small>
        </div>
        <div class="row">
            <div class="col-6 mb-3">
                <label class="form-label">Mulai Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-6 mb-3">
                <label class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
        </div>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <button type="submit" class="btn btn-danger"><i class="bi bi-printer"></i> Cetak Rekap Pengeluaran</button>
      </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#kasTable').DataTable({
            "order": [[1, "desc"]],
            "paging": false,
            "info": false,
            "language": {
                "search": "Cari Transaksi:"
            }
        });
    });
</script>
@endpush
@endsection
