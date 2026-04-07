@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Manajemen User System</h4>
    <a href="{{ route('users.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-circle"></i> Tambah User Baru
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="tableUsers">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>NAMA LENGKAP</th>
                        <th>EMAIL</th>
                        <th>HAK AKSES / ROLE</th>
                        <th width="15%" class="text-center"><i class="bi bi-gear-fill"></i> OPSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-medium">{{ $user->name }}</td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>
                                @if($user->isAdmin())
                                    <span class="badge bg-danger rounded-pill px-3 py-2">SUPER ADMIN</span>
                                @elseif($user->isFinance())
                                    <span class="badge bg-primary rounded-pill px-3 py-2">FINANCE</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-3 py-2">OPERATOR LAPANGAN</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Role atau Password">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    
                                    @if(auth()->id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Pengguna ini secara PERMANEN?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus Akun">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 border-top pt-3">
            <small class="text-muted">Menampilkan {{ $users->firstItem() ?? 0 }} sampai {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} total akun</small>
            <div>
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tableUsers').DataTable({
            "paging": false,
            "info": false,
            "language": {
                "search": "Cari Akun:",
                "zeroRecords": "Tidak ada data akun pengguna ditemukan"
            }
        });
    });
</script>
@endpush
