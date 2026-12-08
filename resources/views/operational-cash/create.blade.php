@extends('layouts.app')

@php
    $isBelanja = ($fixedType ?? null) === 'pengeluaran';
    $isTabungan = ($fixedType ?? null) === 'tabungan';
    $isSplit = $isBelanja || $isTabungan;
    $backUrl = $isBelanja ? route('belanja-harian.index') : ($isTabungan ? route('tabungan.index') : route('operational-cash.index'));
    $redirectName = $isBelanja ? 'belanja-harian.index' : ($isTabungan ? 'tabungan.index' : 'operational-cash.index');
@endphp

@section('title', $isBelanja ? 'Catat Belanja Harian' : ($isTabungan ? 'Catat Tabungan' : 'Catat Kas & Belanja Harian'))
@section('page-title', $isBelanja ? 'Catat Belanja Harian Warung' : ($isTabungan ? 'Catat Setoran Tabungan Harian' : 'Catat Belanja Warung & Tabungan Kasir'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="bi {{ $isTabungan ? 'bi-piggy-bank-fill text-success' : 'bi-cart-dash-fill text-danger' }}"></i>
                    {{ $isBelanja ? 'Formulir Belanja Harian' : ($isTabungan ? 'Formulir Tabungan Harian' : 'Formulir Kas Harian Kasir') }}
                </h6>
                <a href="{{ $backUrl }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('operational-cash.store') }}" method="POST">
                    @csrf
                    @if($isSplit)
                        <input type="hidden" name="type" value="{{ $fixedType }}">
                        <input type="hidden" name="redirect_to" value="{{ $redirectName }}">
                    @endif

                    <div class="row g-3 mb-3">
                        @if(!$isSplit)
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Catatan Kas <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="type" id="type-pengeluaran" value="pengeluaran" {{ old('type', 'pengeluaran') === 'pengeluaran' ? 'checked' : '' }} required>
                                    <label class="btn btn-outline-danger w-100 py-2 text-center" for="type-pengeluaran">
                                        <i class="bi bi-cart-dash d-block fs-5 mb-1"></i>
                                        <span class="small fw-bold">Belanja Barang</span>
                                    </label>
                                </div>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="type" id="type-tabungan" value="tabungan" {{ old('type') === 'tabungan' ? 'checked' : '' }} required>
                                    <label class="btn btn-outline-success w-100 py-2 text-center" for="type-tabungan">
                                        <i class="bi bi-piggy-bank d-block fs-5 mb-1"></i>
                                        <span class="small fw-bold">Menabung Kas</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="{{ $isSplit ? 'col-12' : 'col-md-6' }}">
                            <label for="date" class="form-label fw-semibold">Tanggal & Waktu <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d')) }}" required>
                                <input type="text" name="time" id="time" class="form-control" style="max-width: 90px;" value="{{ old('time', date('H:i')) }}" placeholder="HH:MM">
                            </div>
                            @error('date')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Cabang --}}
                    @if($userBranch)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Cabang Penugasan</label>
                            <div class="p-2 bg-light rounded border d-flex align-items-center">
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                                <div>
                                    <strong>{{ $userBranch->name }}</strong>
                                    <small class="text-muted d-block">{{ $userBranch->address }}</small>
                                </div>
                            </div>
                            <input type="hidden" name="branch_id" value="{{ $userBranch->id }}">
                        </div>
                    @else
                        <div class="mb-3">
                            <label for="branch_id" class="form-label fw-semibold">Cabang Warung</label>
                            <select name="branch_id" id="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                                <option value="">-- Pilih Cabang --</option>
                                @foreach($branches as $b)
                                    <option value="{{ $b->id }}" {{ old('branch_id') == $b->id ? 'selected' : '' }}>
                                        {{ $b->name }} ({{ $b->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('branch_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    @include('operational-cash._item_fields', ['cash' => null])

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                            <i class="bi bi-save me-1"></i> {{ $isBelanja ? 'Simpan Belanja Harian' : ($isTabungan ? 'Simpan Tabungan' : 'Simpan Catatan Kas') }}
                        </button>
                        <a href="{{ $backUrl }}" class="btn btn-light border px-3">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
