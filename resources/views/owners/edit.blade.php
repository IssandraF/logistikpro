@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('owners.index') }}" class="btn btn-outline-secondary me-3"><i class="bi bi-arrow-left"></i> Batal</a>
                <h4 class="mb-0">Edit Profil Perusahaan</h4>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form action="{{ route('owners.update', $owner->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <h6 class="fw-bold mt-2 mb-3 border-bottom pb-2">Identitas Usaha / Penanda Tangan</h6>
                        <div class="mb-3">
                            <label class="form-label">Nama Perusahaan / Usaha <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $owner->nama) }}" required>
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <h6 class="fw-bold mt-5 mb-3 border-bottom pb-2">Informasi Rekening Bank Pembayaran</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Bank <span class="text-danger">*</span></label>
                                <input type="text" name="nama_bank" class="form-control @error('nama_bank') is-invalid @enderror" value="{{ old('nama_bank', $owner->nama_bank) }}" required>
                                @error('nama_bank') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor Rekening <span class="text-danger">*</span></label>
                                <input type="text" name="no_rek" class="form-control @error('no_rek') is-invalid @enderror" value="{{ old('no_rek', $owner->no_rek) }}" required>
                                @error('no_rek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Atas Nama Pemilik Rekening <span class="text-danger">*</span></label>
                            <input type="text" name="atas_nama" class="form-control @error('atas_nama') is-invalid @enderror" value="{{ old('atas_nama', $owner->atas_nama) }}" required>
                            @error('atas_nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-warning w-100 py-2 fw-bold text-dark">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
