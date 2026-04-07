@extends('layouts.app')

@section('content')
<div class="container">

    <h4>Tambah Proyek</h4>

    <form action="{{ route('proyeks.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama Proyek</label>
            <input type="text"
                name="nama_proyek"
                class="form-control"
                required>
        </div>

        <button class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('proyeks.index') }}"
            class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>
@endsection