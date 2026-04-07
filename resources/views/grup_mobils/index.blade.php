@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Grup Mobil / Vendor</h2>
        <a href="{{ route('grup-mobils.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Grup</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Nama Grup</th>
                            <th>Nama PIC / Ketua</th>
                            <th>No. Handphone</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grupan as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration + $grupan->firstItem() - 1 }}</td>
                            <td>{{ $item->nama_grup }}</td>
                            <td>{{ $item->nama_pic ?? '-' }}</td>
                            <td>{{ $item->no_hp ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('grup-mobils.edit', $item->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('grup-mobils.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus grup ini? Kas Bon dan data terkait bisa terpengaruh.')" title="Hapus">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data grup mobil.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $grupan->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
