@extends('layouts.app')

@section('content')
<div class="container">

<h4>Tambah Lokasi Proyek</h4>

<form action="{{ route('lokasi-proyeks.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Nama Lokasi</label>
<input type="text"
name="nama_lokasi"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat"
class="form-control"></textarea>
</div>

<button class="btn btn-success">Simpan</button>

<a href="{{ route('lokasi-proyeks.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>
@endsection