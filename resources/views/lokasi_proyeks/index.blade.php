@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex flex-column flex-md-row justify-content-between mb-3 align-items-md-center">
        <h4 class="mb-2 mb-md-0">Lokasi Proyek</h4>

        <a href="{{ route('lokasi-proyeks.create') }}"
            class="btn btn-primary w-95 w-md-auto">
            <i class="bi bi-plus-circle me-1"></i> Tambah Lokasi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive bg-white rounded shadow-sm border">
        <table class="table table-bordered table-hover mb-0">

            <thead class="table-light">
                <tr>
                    <th width="50" class="text-center">No</th>
                    <th>Nama Lokasi</th>
                    <th>Alamat</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($lokasis as $lokasi)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="align-middle">{{ $lokasi->nama_lokasi }}</td>
                    <td class="align-middle">{{ $lokasi->alamat }}</td>

                    <td class="text-center">

                        <a href="{{ route('lokasi-proyeks.edit',$lokasi->id) }}"
                            class="btn btn-warning btn-sm mb-1 mb-md-0">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form action="{{ route('lokasi-proyeks.destroy',$lokasi->id) }}"
                            method="POST"
                            style="display:inline-block">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus data?')">
                                <i class="bi bi-trash"></i>
                            </button>

                        </form>

                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Belum ada data.</td>
                </tr>
                @endforelse

            </tbody>

        </table>
    </div>

    <div class="mt-3">
        {{ $lokasis->links() }}
    </div>

    {{ $lokasis->links() }}

</div>
@endsection