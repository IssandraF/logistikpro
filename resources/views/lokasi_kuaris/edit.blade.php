@extends('layouts.app')

@section('content')
<div class="container">

<h4>Edit Lokasi Kuari</h4>

<form action="{{ route('lokasi-kuaris.update',$lokasiKuari->id) }}"
method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Nama Kuari</label>

<input type="text"
name="nama_lokasi"
class="form-control"
value="{{ $lokasiKuari->nama_lokasi }}"
required>

</div>

<div class="mb-3">

<label>Harga Material</label>

<input type="number"
name="harga_material_default"
class="form-control"
value="{{ $lokasiKuari->harga_material_default }}"
required>

</div>

<button class="btn btn-success">
Update
</button>

<a href="{{ route('lokasi-kuaris.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>
@endsection