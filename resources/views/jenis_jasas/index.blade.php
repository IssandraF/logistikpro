@extends('layouts.app')

@section('content')
<div class="container">

<div class="d-flex flex-column flex-md-row justify-content-between mb-3 align-items-md-center">
<h4 class="mb-2 mb-md-0">Jenis Jasa</h4>

<a href="{{ route('jenis-jasas.create') }}"
class="btn btn-primary w-95 w-md-auto">
<i class="bi bi-plus-circle me-1"></i> Tambah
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
<th>Nama Jasa</th>
<th width="150" class="text-center">Aksi</th>
</tr>

</thead>

<tbody>

@forelse($jenisJasas as $item)

<tr>

<td class="text-center">{{ $loop->iteration }}</td>

<td class="align-middle">{{ $item->nama_js }}</td>

<td class="text-center">

<a href="{{ route('jenis-jasas.edit',$item->id) }}"
class="btn btn-warning btn-sm mb-1 mb-md-0">
<i class="bi bi-pencil"></i>
</a>

<form action="{{ route('jenis-jasas.destroy',$item->id) }}"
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
<td colspan="3" class="text-center text-muted py-3">Belum ada data.</td>
</tr>
@endforelse

</tbody>

</table>
</div>

<div class="mt-3">
{{ $jenisJasas->links() }}
</div>

</div>
@endsection