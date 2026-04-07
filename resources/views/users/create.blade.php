@extends('layouts.app')

@section('content')
<div class="container-fluid max-w-4xl">
    <div class="d-flex align-items-center mb-4 gap-3">
        <a href="{{ route('users.index') }}" class="btn btn-light border shadow-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
        <h4 class="mb-0 fw-bold">Tambah Pengguna Baru & Hak Akses</h4>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Nama Lengkap Pekerja</label>
                        <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name') }}" required autofocus placeholder="Contoh: Budi Rahman">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Email System</label>
                        <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="Contoh: budi@logistikpro.com">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <hr class="text-muted opacity-25">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold small text-muted text-uppercase">Pilih Hak Akses (Role)</label>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="border rounded p-3 d-block cursor-pointer position-relative bg-light h-100">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="role" value="operator" id="roleOp" checked>
                                        <label class="form-check-label fw-bold text-dark" for="roleOp">Operator Lapangan</label>
                                        <p class="text-muted small mt-1 mb-0 lh-sm">Hanya bisa akses menu Transaksi Trip dan Input Data PO Lapangan.</p>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <label class="border border-primary rounded p-3 d-block cursor-pointer position-relative bg-primary bg-opacity-10 h-100">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="role" value="finance" id="roleFin" {{ old('role') == 'finance' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold text-dark" for="roleFin">Admin Finance</label>
                                        <p class="text-muted small mt-1 mb-0 lh-sm">Akses Laporan Keuangan, buat Invoice, Kelola Uang Masuk & Keluar (Kas).</p>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <label class="border border-danger rounded p-3 d-block cursor-pointer position-relative bg-danger bg-opacity-10 h-100">
                                    <div class="form-check text-danger">
                                        <input class="form-check-input" type="radio" name="role" value="admin" id="roleAdm" {{ old('role') == 'admin' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="roleAdm">Super Admin</label>
                                        <p class="small mt-1 mb-0 lh-sm opacity-75">Kontrol penuh ke seluruh Master Data, Profil Perusahaan, dan Users.</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                        @error('role')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <hr class="text-muted opacity-25">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Password Initial</label>
                        <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" required placeholder="Minimal 8 karakter">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted text-uppercase">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control form-control-lg" required placeholder="Ketik ulang password">
                    </div>
                </div>

                <div class="mt-5 text-end bg-light p-3 rounded border">
                    <button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm fw-bold">
                        <i class="bi bi-person-plus-fill me-2"></i> Buat Pengguna Baru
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
