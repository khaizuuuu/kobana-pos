@extends('layouts.app')

@section('title', 'Manajemen Cabang')
@section('page-title', 'Manajemen Cabang & Outlet')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <h6 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
            <i class="bi bi-shop text-danger"></i> Daftar Cabang Kobana
        </h6>
        <a href="{{ route('branches.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle-fill me-1"></i> Tambah Cabang
        </a>
    </div>

    <div class="card-body border-bottom bg-light py-3">
        <form method="GET" action="{{ route('branches.index') }}" class="row g-2">
            <div class="col-12 col-sm-8 col-md-6">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama atau kode cabang..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-12 col-sm-4 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm flex-fill">Cari</button>
                @if(request()->filled('search'))
                    <a href="{{ route('branches.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 90px;">Kode</th>
                        <th>Nama Cabang</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th class="text-center">Pengguna / Trx</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($branches as $branch)
                        <tr>
                            <td><span class="badge bg-dark px-2 py-1">{{ $branch->code }}</span></td>
                            <td class="fw-semibold text-dark">{{ $branch->name }}</td>
                            <td class="small text-muted">{{ $branch->address ?: '-' }}</td>
                            <td class="small text-muted">{{ $branch->phone ?: '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('branches.edit', $branch) }}"
                                   class="badge bg-secondary bg-opacity-10 text-dark border px-2 py-1 text-decoration-none"
                                   title="Klik untuk ubah daftar pengguna cabang">
                                    {{ $branch->users_count }} user · {{ number_format($branch->transactions_count, 0, ',', '.') }} trx
                                </a>
                                @if($branch->users->isNotEmpty())
                                    <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                        {{ $branch->users->pluck('name')->join(', ') }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($branch->is_active)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">
                                        <i class="bi bi-check-circle-fill me-1"></i> Aktif
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1">
                                        <i class="bi bi-x-circle-fill me-1"></i> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('branches.edit', $branch) }}" class="btn btn-outline-primary" title="Edit Cabang">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('branches.toggle-status', $branch) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn {{ $branch->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                                title="{{ $branch->is_active ? 'Nonaktifkan Cabang' : 'Aktifkan Cabang' }}"
                                                data-confirm
                                                data-confirm-title="Ubah Status Cabang"
                                                data-confirm-message="Yakin ingin {{ $branch->is_active ? 'menonaktifkan' : 'mengaktifkan' }} cabang {{ $branch->name }}?"
                                                data-confirm-btn="Ya, Ubah">
                                            <i class="bi {{ $branch->is_active ? 'bi-eye-slash-fill' : 'bi-eye-fill' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('branches.destroy', $branch) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-delete"
                                                title="Hapus Cabang"
                                                data-confirm-delete
                                                data-confirm-title="Hapus Cabang"
                                                data-confirm-message="Yakin ingin menghapus cabang {{ $branch->name }}?">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-shop fs-3 d-block mb-1"></i> Belum ada data cabang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($branches->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $branches->links() }}
        </div>
    @endif
</div>
@endsection
