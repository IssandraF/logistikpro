@extends('layouts.app')

@section('content')
<div class="container">

<div class="d-flex flex-column flex-md-row justify-content-between mb-3 align-items-md-center">
<h4 class="mb-2 mb-md-0">Proyek Lokasi</h4>

<a href="{{ route('proyek-lokasis.create') }}"
class="btn btn-primary w-95 w-md-auto">
<i class="bi bi-plus-circle me-1"></i> Tambah Data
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
<th class="text-center">No</th>
<th>Proyek</th>
<th>Lokasi</th>
<th>Jenis Jasa</th>
<th class="text-end">Harga Trip</th>
<th class="text-center">Status</th>
<th class="text-center">Aksi</th>
</tr>
</thead>

<tbody>

@forelse($data as $item)

<tr>

<td class="text-center">{{ $loop->iteration }}</td>

<td class="align-middle">{{ $item->proyek->nama_proyek }}</td>

<td class="align-middle">{{ $item->lokasiProyek->nama_lokasi }}</td>

<td class="align-middle">{{ $item->jenisJasa->nama_js ?? '-' }}</td>

<td class="text-end align-middle">Rp {{ number_format($item->harga_trip_default) }}</td>

<td class="text-center align-middle">
@if($item->aktif)
<span class="badge bg-success">Aktif</span>
@else
<span class="badge bg-danger">Nonaktif</span>
@endif
</td>

<td class="text-center">

<a href="{{ route('proyek-lokasis.edit',$item->id) }}"
class="btn btn-warning btn-sm mb-1 mb-md-0">
<i class="bi bi-pencil"></i>
</a>

<form action="{{ route('proyek-lokasis.destroy',$item->id) }}"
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
<td colspan="7" class="text-center text-muted py-3">Belum ada data.</td>
</tr>
@endforelse

</tbody>

</table>
</div>

<div class="mt-3">
{{ $data->links() }}
</div>

</div>
@endsection