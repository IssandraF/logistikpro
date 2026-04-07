@extends('layouts.app')

@section('content')
<div class="container">

<h4>Tambah Proyek Lokasi</h4>

<form action="{{ route('proyek-lokasis.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Proyek</label>

<select name="proyek_id" class="form-control" required>

<option value="">-- pilih proyek --</option>

@foreach($proyeks as $proyek)

<option value="{{ $proyek->id }}">
{{ $proyek->nama_proyek }}
</option>

@endforeach

</select>

</div>

<div class="mb-3">
<label>Lokasi Bongkar</label>

<select name="lokasi_proyek_id"
class="form-control"
required>

<option value="">-- pilih lokasi --</option>

@foreach($lokasis as $lokasi)

<option value="{{ $lokasi->id }}">
{{ $lokasi->nama_lokasi }}
</option>

@endforeach

</select>

</div>

<div class="mb-3">
<label>Jenis Jasa</label>

<select name="jenis_jasa_id"
class="form-control"
required>

<option value="">-- pilih jenis jasa --</option>

@foreach($jenisJasas as $jasa)

<option value="{{ $jasa->id }}">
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
required>
</div>

<div class="mb-3">

<label>Status</label>

<select name="aktif"
class="form-control">

<option value="1">Aktif</option>
<option value="0">Nonaktif</option>

</select>

</div>

<button class="btn btn-success">Simpan</button>

<a href="{{ route('proyek-lokasis.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>
@endsection