@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Daftar Profil Perusahaan / Owner</h4>
        <a href="{{ route('owners.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Perusahaan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="py-3">Nama Perusahaan</th>
                            <th class="py-3">Bank & No Rekening</th>
                            <th class="py-3">Atas Nama</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($owners as $index => $owner)
                        <tr>
                            <td class="px-4">{{ $owners->firstItem() + $index }}</td>
                            <td class="fw-bold">{{ mb_strtoupper($owner->nama) }}</td>
                            <td>
                                <div><span class="badge bg-secondary">{{ mb_strtoupper($owner->nama_bank) }}</span></div>
                                <div class="text-muted small mt-1">{{ $owner->no_rek }}</div>
                            </td>
                            <td>{{ mb_strtoupper($owner->atas_nama) }}</td>
                            <td class="px-4 text-end">
                                <a href="{{ route('owners.edit', $owner->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('owners.destroy', $owner->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus perusahaan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada profil perusahaan / owner.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($owners->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $owners->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
