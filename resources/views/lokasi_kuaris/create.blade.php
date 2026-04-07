@extends('layouts.app')

@section('content')
<div class="container">

<h4>Tambah Lokasi Kuari</h4>

<form action="{{ route('lokasi-kuaris.store') }}"
method="POST">

@csrf

<div class="mb-3">
<label>Nama Kuari</label>

<input type="text"
name="nama_lokasi"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Harga Material</label>

<input type="number"
name="harga_material_default"
class="form-control"
required>

</div>

<button class="btn btn-success">
Simpan
</button>

<a href="{{ route('lokasi-kuaris.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>
@endsection