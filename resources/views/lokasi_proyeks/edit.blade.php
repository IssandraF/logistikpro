@extends('layouts.app')

@section('content')
<div class="container">

<h4>Edit Lokasi Proyek</h4>

<form action="{{ route('lokasi-proyeks.update',$lokasiProyek->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Nama Lokasi</label>
<input type="text"
name="nama_lokasi"
class="form-control"
value="{{ $lokasiProyek->nama_lokasi }}"
required>
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat"
class="form-control">{{ $lokasiProyek->alamat }}</textarea>
</div>

<button class="btn btn-success">Update</button>

<a href="{{ route('lokasi-proyeks.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>
@endsection