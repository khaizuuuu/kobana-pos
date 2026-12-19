@extends('layouts.app')

@php
    $isBelanja = ($fixedType ?? null) === 'pengeluaran';
    $isTabungan = ($fixedType ?? null) === 'tabungan';
    $isSplit = $isBelanja || $isTabungan;
    $pageTitle = $isBelanja ? 'Belanja Harian' : ($isTabungan ? 'Tabungan Harian' : 'Kas & Belanja Harian');
    $headerTitle = $isBelanja ? 'Buku Belanja Harian Warung' : ($isTabungan ? 'Buku Tabungan & Setoran Kas' : 'Buku Kas & Belanja Harian Warung');
    $cardHeading = $isBelanja ? 'Daftar Belanja Harian Warung' : ($isTabungan ? 'Daftar Setoran Tabungan Kasir' : 'Daftar Pengeluaran Belanja & Tabungan Kasir');
    $indexUrl = $isBelanja ? route('belanja-harian.index') : ($isTabungan ? route('tabungan.index') : route('operational-cash.index'));
    $createUrl = $isBelanja ? route('belanja-harian.create') : ($isTabungan ? route('tabungan.create') : route('operational-cash.create'));
    $redirectName = $isBelanja ? 'belanja-harian.index' : ($isTabungan ? 'tabungan.index' : 'operational-cash.index');
    $cardCol = $isSplit ? 'col-12 col-md-6' : 'col-12 col-md-4';
    $canMutate = in_array(auth()->user()->role, ['admin', 'kasir']);
    $colCount = 8 + ($isSplit ? 0 : 1) + ($canMutate ? 1 : 0);
@endphp

@section('title', $pageTitle)
@section('page-title', $headerTitle)

@section('content')
{{-- ─── Kartu Ringkasan ──────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    @if(!$isTabungan)
    <div class="{{ $cardCol }}">
        <div class="card shadow-sm h-100 p-3 border-start border-danger border-4">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-danger bg-opacity-10 p-2 text-danger">
                    <i class="bi bi-cart-dash-fill fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Belanja / Pengeluaran</div>
                    <div class="fw-bold fs-5 text-danger">@rupiah($totalPengeluaran)</div>
                    <small class="text-muted">Beras, gas, minyak, sabun, dll</small>
                </div>
            </div>
        </div>
    </div>
    @endif
    @if(!$isBelanja)
    <div class="{{ $cardCol }}">
        <div class="card shadow-sm h-100 p-3 border-start border-success border-4">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success bg-opacity-10 p-2 text-success">
                    <i class="bi bi-piggy-bank-fill fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Tabungan / Setoran</div>
                    <div class="fw-bold fs-5 text-success">@rupiah($totalTabungan)</div>
                    <small class="text-muted">Disisihkan dari omzet harian</small>
                </div>
            </div>
        </div>
    </div>
    @endif
    <div class="{{ $cardCol }}">
        <div class="card shadow-sm h-100 p-3 border-start border-primary border-4">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary bg-opacity-10 p-2 text-primary">
                    <i class="bi bi-journal-text fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">{{ $isBelanja ? 'Total Catatan Belanja' : ($isTabungan ? 'Total Setoran Tabungan' : 'Total Catatan Kas') }}</div>
                    <div class="fw-bold fs-5 text-dark">{{ number_format($countTotal, 0, ',', '.') }} Transaksi</div>
                    <small class="text-muted">Pada periode filter terpilih</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <h6 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
            <i class="bi {{ $isTabungan ? 'bi-piggy-bank-fill text-success' : 'bi-cart-dash-fill text-danger' }}"></i> {{ $cardHeading }}
        </h6>
        <div class="d-flex flex-wrap gap-2">
            @if(auth()->user()?->role === 'admin' && $records->total() > 0)
                <form action="{{ route('operational-cash.destroy-all') }}" method="POST" class="d-inline" id="del-all-cash">
                    @csrf
                    @method('DELETE')
                    @if($isSplit)
                        <input type="hidden" name="type" value="{{ $fixedType }}">
                        <input type="hidden" name="redirect_to" value="{{ $redirectName }}">
                    @endif
                    <button type="button" class="btn btn-outline-danger btn-sm"
                            data-confirm
                            data-confirm-title="Hapus Semua {{ $pageTitle }}?"
                            data-confirm-message="Semua catatan {{ strtolower($pageTitle) }} akan dihapus permanen. Data tidak dapat dikembalikan!"
                            data-confirm-btn="Ya, Hapus Semua"
                            data-confirm-form="del-all-cash">
                        <i class="bi bi-trash3-fill me-1"></i> Hapus Semua
                    </button>
                </form>
            @endif
            @if($canMutate)
            <a href="{{ $createUrl }}" class="btn {{ $isTabungan ? 'btn-success' : 'btn-danger' }} btn-sm shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> {{ $isBelanja ? '+ Catat Belanja Harian' : ($isTabungan ? '+ Catat Tabungan' : '+ Catat Belanja / Tabungan') }}
            </a>
            @endif
        </div>
    </div>

    {{-- ─── Filter Bar ─────────────────────────────────────────────────────── --}}
    <div class="card-body border-bottom bg-light py-3">
        <form method="GET" action="{{ $indexUrl }}" class="row g-2 align-items-end">
            <div class="col-12 col-sm-6 col-lg-2">
                <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom->toDateString() }}">
            </div>
            <div class="col-12 col-sm-6 col-lg-2">
                <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $dateTo->toDateString() }}">
            </div>
            @if(!$isSplit)
            <div class="col-12 col-sm-6 col-lg-2">
                <label class="form-label small fw-semibold mb-1">Jenis Kas</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    <option value="pengeluaran" {{ $type === 'pengeluaran' ? 'selected' : '' }}>Belanja Barang (Keluar)</option>
                    <option value="tabungan" {{ $type === 'tabungan' ? 'selected' : '' }}>Tabungan / Setoran (Masuk)</option>
                </select>
            </div>
            @endif
            <div class="col-12 col-sm-6 {{ $isSplit ? 'col-lg-3' : 'col-lg-2' }}">
                <label class="form-label small fw-semibold mb-1">Cabang</label>
                @if(auth()->user()->isKasir() && auth()->user()->effectiveBranchId())
                    <div class="form-control form-control-sm bg-light text-muted text-truncate">
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ auth()->user()->effectiveBranch()?->name }}
                    </div>
                @else
                    <select name="branch_id" class="form-select form-select-sm">
                        <option value="">Semua Cabang</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>
            <div class="col-12 col-sm-6 {{ $isSplit ? 'col-lg-3' : 'col-lg-2' }}">
                <label class="form-label small fw-semibold mb-1">{{ $isTabungan ? 'Cari Tabungan' : 'Cari Keperluan' }}</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="{{ $isTabungan ? 'Setoran harian, brankas...' : 'Beras, gas, kantong...' }}" value="{{ $search }}">
            </div>
            <div class="col-12 col-sm-6 col-lg-2 d-flex gap-1">
                <button type="submit" class="btn btn-secondary btn-sm flex-fill">
                    <i class="bi bi-filter"></i> Filter
                </button>
                @if(request()->hasAny(['date_from', 'date_to', 'type', 'branch_id', 'search']))
                    <a href="{{ $indexUrl }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- ─── Tabel Riwayat ───────────────────────────────────────────────── --}}
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Waktu</th>
                        <th>Cabang</th>
                        <th>Kasir</th>
                        @if(!$isSplit)
                        <th>Jenis</th>
                        @endif
                        <th>{{ $isTabungan ? 'Keterangan Tabungan' : 'Nama Barang / Keperluan' }}</th>
                        <th>Kategori</th>
                        <th class="text-end">Nominal (Rp)</th>
                        <th>Catatan</th>
                        @if($canMutate)
                        <th style="width: 100px;" class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $index => $row)
                        <tr>
                            <td class="text-muted small">{{ $records->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $row->date->format('d/m/Y') }}</div>
                                <small class="text-muted">{{ $row->time ? substr($row->time, 0, 5) : '-' }}</small>
                            </td>
                            <td>
                                @if($row->branch)
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $row->branch->name }}
                                    </span>
                                @else
                                    <span class="text-muted small">Pusat</span>
                                @endif
                            </td>
                            <td>
                                <span class="small fw-semibold text-dark">{{ $row->user?->name ?? 'Kasir' }}</span>
                            </td>
                            @if(!$isSplit)
                            <td>
                                @if($row->type === 'tabungan')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">
                                        <i class="bi bi-piggy-bank me-1"></i> Tabungan
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1">
                                        <i class="bi bi-cart-dash me-1"></i> Belanja Barang
                                    </span>
                                @endif
                            </td>
                            @endif
                            <td>
                                <div class="fw-bold text-dark">{{ $row->name }}</div>
                            </td>
                            <td>
                                @if($row->category)
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border px-2 py-1 small">
                                        {{ $row->category }}
                                    </span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($row->type === 'tabungan')
                                    <span class="fw-bold text-success fs-6">+ @rupiah($row->amount)</span>
                                @else
                                    <span class="fw-bold text-danger fs-6">- @rupiah($row->amount)</span>
                                @endif
                            </td>
                            <td class="small text-muted" style="max-width: 200px;">
                                {{ $row->notes ?? '-' }}
                            </td>
                            @if($canMutate)
                            <td class="text-end">
                                @if(auth()->user()->isAdmin() || ($row->user_id === auth()->id() && $row->date->isToday()))
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('operational-cash.edit', $isSplit ? ['operational_cash' => $row, 'mode' => $fixedType] : $row) }}" class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="{{ route('operational-cash.destroy', $row) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            @if($isSplit)
                                                <input type="hidden" name="redirect_to" value="{{ $redirectName }}">
                                            @endif
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus" data-confirm-delete data-confirm-title="Hapus Catatan" data-confirm-message="Yakin ingin menghapus catatan &quot;{{ $row->name }}&quot;?">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $colCount }}" class="text-center py-5 text-muted">
                                <i class="bi {{ $isTabungan ? 'bi-piggy-bank' : 'bi-wallet2' }} fs-1 d-block mb-2 opacity-50"></i>
                                Belum ada catatan {{ $isBelanja ? 'belanja harian' : ($isTabungan ? 'tabungan' : 'pengeluaran belanja atau tabungan') }} pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($records->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $records->links() }}
        </div>
    @endif
</div>
@endsection
