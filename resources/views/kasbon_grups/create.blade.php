@extends('layouts.app')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-auto">
        <a href="{{ route('kasbon-grups.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="col">
        <h2 class="mb-0">Berikan Kas Bon Baru</h2>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('kasbon-grups.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="owner_id" class="form-label">Pemberi Pinjaman (Owner PO) <span class="text-danger">*</span></label>
                <select name="owner_id" class="form-select @error('owner_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Owner Pemberi Dana --</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                            {{ $owner->nama }}
                        </option>
                    @endforeach
                </select>
                @error('owner_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="grup_mobil_id" class="form-label">Grup Mobil / Vendor <span class="text-danger">*</span></label>
                <select name="grup_mobil_id" class="form-select @error('grup_mobil_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Grup Vendor --</option>
                    @foreach($grups as $grup)
                        <option value="{{ $grup->id }}" {{ old('grup_mobil_id') == $grup->id ? 'selected' : '' }}>
                            {{ $grup->nama_grup }} (PIC: {{ $grup->nama_pic }})
                        </option>
                    @endforeach
                </select>
                @error('grup_mobil_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal Pencairan <span class="text-danger">*</span></label>
                <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                @error('tanggal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nominal" class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="nominal" class="form-control @error('nominal') is-invalid @enderror" value="{{ old('nominal') }}" required>
                @error('nominal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan / Catatan</label>
                <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="2">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="bukti_transfer" class="form-label">Bukti Transfer (Opsional)</label>
                <input type="file" name="bukti_transfer" class="form-control @error('bukti_transfer') is-invalid @enderror" accept="image/*,.pdf">
                <small class="text-muted">Format: JPG, PNG, PDF. Maks: 2MB</small>
                @error('bukti_transfer')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan Pinjaman</button>
        </form>
    </div>
</div>
@endsection
