@extends('layouts.app')

@section('content')
<div class="container-fluid max-w-4xl">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="{{ route('users.index') }}" class="btn btn-light border shadow-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
        <h4 class="mb-0 fw-bold">Edit Role & Profil Pengguna</h4>
    </div>

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="{{ route('users.update', $user->id) }}">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Nama Lengkap Pekerja</label>
                        <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Email System</label>
                        <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <hr class="text-muted opacity-25">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold small text-muted text-uppercase">Ubah Hak Akses (Role)</label>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="border rounded p-3 d-block cursor-pointer position-relative {{ old('role', $user->role) == 'operator' ? 'bg-secondary bg-opacity-10 border-secondary' : 'bg-light' }} h-100">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="role" value="operator" id="roleOp" {{ old('role', $user->role) == 'operator' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold text-dark" for="roleOp">Operator Lapangan</label>
                                        <p class="text-muted small mt-1 mb-0 lh-sm">Hanya Transaksi Trip dan DO Input.</p>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <label class="border rounded p-3 d-block cursor-pointer position-relative {{ old('role', $user->role) == 'finance' ? 'bg-primary bg-opacity-10 border-primary' : 'bg-light' }} h-100">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="role" value="finance" id="roleFin" {{ old('role', $user->role) == 'finance' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold text-dark" for="roleFin">Admin Finance</label>
                                        <p class="text-muted small mt-1 mb-0 lh-sm">Akses Keuangan, Invoice, Kas.</p>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <label class="border rounded p-3 d-block cursor-pointer position-relative {{ old('role', $user->role) == 'admin' ? 'bg-danger bg-opacity-10 border-danger text-danger' : 'bg-light' }} h-100">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="role" value="admin" id="roleAdm" {{ old('role', $user->role) == 'admin' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="roleAdm">Super Admin</label>
                                        <p class="small mt-1 mb-0 lh-sm opacity-75">Kontrol penuh Master Data, Perusahaan, & Akun User.</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                        @error('role')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <hr class="text-muted opacity-25">
                    </div>
                    
                    <div class="col-12 mb-2">
                        <div class="alert alert-info py-2 d-flex align-items-center mb-0">
                            <i class="bi bi-info-circle-fill me-2 fs-5"></i> 
                            <small>Kosongkan kolom sandi (Password) di bawah ini jika Anda <b>TIDAK</b> ingin mengubah sandi lama pengguna ini.</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Update Sandi / Password Baru</label>
                        <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" placeholder="Isi hanya jika ingin diganti">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Konfirmasi Sandi Baru</label>
                        <input type="password" name="password_confirmation" class="form-control form-control-lg" placeholder="Ulangi Sandi Baru">
                    </div>
                </div>

                <div class="mt-5 text-end bg-light p-3 rounded border">
                    <button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm fw-bold">
                        <i class="bi bi-save2-fill me-2"></i> Simpan Perubahan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
</style>
@endsection
