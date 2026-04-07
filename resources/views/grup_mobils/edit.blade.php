@extends('layouts.app')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-auto">
        <a href="{{ route('grup-mobils.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="col">
        <h2 class="mb-0">Edit Grup Mobil/Vendor</h2>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('grup-mobils.update', $grupMobil->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_grup" class="form-label">Nama Grup / Vendor <span class="text-danger">*</span></label>
                <input type="text" name="nama_grup" class="form-control @error('nama_grup') is-invalid @enderror" value="{{ old('nama_grup', $grupMobil->nama_grup) }}" required>
                @error('nama_grup')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama_pic" class="form-label">Nama PIC / Ketua Grup</label>
                <input type="text" name="nama_pic" class="form-control @error('nama_pic') is-invalid @enderror" value="{{ old('nama_pic', $grupMobil->nama_pic) }}">
                @error('nama_pic')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label">No. Handphone</label>
                <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $grupMobil->no_hp) }}">
                @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-warning">Perbarui Grup</button>
        </form>
    </div>
</div>
@endsection
