@extends('layouts.app')

@section('content')
<div class="container">

<h4>Tambah Jenis Jasa</h4>

<form action="{{ route('jenis-jasas.store') }}"
method="POST">

@csrf

<div class="mb-3">

<label>Nama Jasa</label>

<input type="text"
name="nama_js"
class="form-control"
required>

</div>

<button class="btn btn-success">
Simpan
</button>

<a href="{{ route('jenis-jasas.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>
@endsection