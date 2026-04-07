@extends('layouts.app')

@section('content')
<div class="container">

<h4>Edit Jenis Jasa</h4>

<form action="{{ route('jenis-jasas.update',$jenisJasa->id) }}"
method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Nama Jasa</label>

<input type="text"
name="nama_js"
class="form-control"
value="{{ $jenisJasa->nama_js }}"
required>

</div>

<button class="btn btn-success">
Update
</button>

<a href="{{ route('jenis-jasas.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>
@endsection