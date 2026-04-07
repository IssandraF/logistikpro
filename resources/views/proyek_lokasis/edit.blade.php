@extends('layouts.app')

@section('content')
<div class="container">

<h4>Edit Proyek Lokasi</h4>

<form action="{{ route('proyek-lokasis.update',$proyekLokasi->id) }}"
method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Proyek</label>

<select name="proyek_id"
class="form-control">

@foreach($proyeks as $proyek)

<option value="{{ $proyek->id }}"
@if($proyekLokasi->proyek_id == $proyek->id)
selected
@endif>

{{ $proyek->nama_proyek }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Lokasi</label>

<select name="lokasi_proyek_id"
class="form-control">

@foreach($lokasis as $lokasi)

<option value="{{ $lokasi->id }}"
@if($proyekLokasi->lokasi_proyek_id == $lokasi->id)
selected
@endif>

{{ $lokasi->nama_lokasi }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">
<label>Jenis Jasa</label>

<select name="jenis_jasa_id"
class="form-control">

@foreach($jenisJasas as $jasa)

<option value="{{ $jasa->id }}"
@if($proyekLokasi->jenis_jasa_id == $jasa->id)
selected
@endif>

{{ $jasa->nama_js }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Harga Trip</label>

<input type="number"
name="harga_trip_default"
class="form-control"
value="{{ $proyekLokasi->harga_trip_default }}">

</div>

<div class="mb-3">

<label>Status</label>

<select name="aktif"
class="form-control">

<option value="1"
@if($proyekLokasi->aktif)
selected
@endif>
Aktif
</option>

<option value="0"
@if(!$proyekLokasi->aktif)
selected
@endif>
Nonaktif
</option>

</select>

</div>

<button class="btn btn-success">Update</button>

<a href="{{ route('proyek-lokasis.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>
@endsection