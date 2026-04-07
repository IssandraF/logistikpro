@extends('layouts.app')

@section('content')
<div class="container">

    <h4>Edit Proyek</h4>

    <form action="{{ route('proyeks.update',$proyek->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Proyek</label>
            <input type="text"
                name="nama_proyek"
                class="form-control"
                value="{{ $proyek->nama_proyek }}"
                required>
        </div>

        <button class="btn btn-success">
            Update
        </button>

        <a href="{{ route('proyeks.index') }}"
            class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>
@endsection