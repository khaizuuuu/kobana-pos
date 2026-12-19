@extends('layouts.app')

@section('title', 'Kasir / Input Transaksi')
@section('page-title', 'Kasir & Input Transaksi Baru')

@section('content')
<form id="transaction-form" method="POST" action="{{ route('transactions.store') }}" enctype="multipart/form-data" class="pb-5 pb-lg-0">
    @csrf
    <input type="hidden" name="cart" id="cart-input" value="[]" />

    <!-- Bar Informasi Cabang & Kasir -->
    <div class="card shadow-sm mb-4 border-start border-4 border-danger">
        <div class="card-body py-2 px-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div class="d-flex align-items-center gap-2 flex-grow-1 min-w-0">
                <span class="badge bg-danger p-2 flex-shrink-0"><i class="bi bi-shop fs-6"></i></span>
                <div class="flex-grow-1 min-w-0">
                    @if($userBranch)
                        <div class="fw-bold text-dark fs-6">{{ $userBranch->name }}</div>
                        <small class="text-muted d-block"><i class="bi bi-geo-alt me-1"></i>{{ $userBranch->address }}</small>
                        <input type="hidden" name="branch_id" value="{{ $userBranch->id }}">
                    @else
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <label for="branch_select" class="fw-bold text-dark small mb-0 text-nowrap">Pilih Cabang:</label>
                            <select name="branch_id" id="branch_select" class="form-select form-select-sm flex-grow-1" style="max-width: 280px;" required>
                                @foreach($branches as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->code }})</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>
            </div>
            <div class="text-md-end small text-muted">
                Kasir Bertugas: <strong class="text-dark">{{ auth()->user()->name }}</strong>
            </div>
        </div>
    </div>

    <div class="row g-4">
        @include('transactions._menu_selector', [
            'menuTitle' => 'Pilih Menu Aktif',
            'menuEmptyText' => 'Tidak ada menu aktif. Silakan tambahkan menu terlebih dahulu di Master Menu.',
        ])

        <!-- Keranjang Belanja -->
        <div class="col-lg-5" id="cart-section">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-cart3 text-primary"></i> Keranjang Transaksi
                    </h6>
                    <button type="button" class="btn btn-outline-danger btn-sm" id="btn-clear-cart" style="display: none;">
                        <i class="bi bi-trash"></i> Kosongkan
                    </button>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                        <table class="table table-sm table-hover align-middle mb-0" id="cart-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Menu</th>
                                    <th class="text-center" style="width: 70px;">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                    <th style="width: 40px;"></th>
                                </tr>
                            </thead>
                            <tbody id="cart-items-body">
                                <tr id="empty-cart-row">
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-cart-x fs-1 d-block mb-2 opacity-50"></i>
                                        Keranjang masih kosong.<br><small>Pilih menu di samping untuk menambahkan.</small>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-light border-top p-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Jumlah Item:</span>
                        <span class="fw-bold fs-6 text-dark" id="summary-total-items">0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold text-dark fs-6">Total Pembayaran:</span>
                        <span class="fw-bold fs-4 text-success" id="summary-total-amount">Rp 0</span>
                    </div>

                    @include('transactions._payment_panel', ['transaction' => null])

                    <button type="button" class="btn btn-success w-100 py-2 fw-semibold fs-6 shadow-sm" id="btn-submit-order" disabled>
                        <i class="bi bi-check2-circle me-1"></i> Proses & Simpan Transaksi
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Bilah Bawah Melayang untuk Kasir Mobile (Floating Cart Bar) -->
<div id="mobile-cart-bar" class="d-lg-none fixed-bottom shadow-lg p-2 px-3 justify-content-between align-items-center" style="z-index: 1040; display: none;">
    <div>
        <div class="small text-muted"><span id="mobile-cart-count">0</span> Item Dipilih</div>
        <div class="fw-bold fs-6 text-success" id="mobile-cart-total">Rp 0</div>
    </div>
    <a href="#cart-section" class="btn btn-sm btn-primary px-3 py-2 fw-semibold" id="btn-scroll-cart">
        <i class="bi bi-cart-check me-1"></i> Ke Pembayaran
    </a>
</div>
@endsection

@push('scripts')
<script>
window.KOBANA_POS_CONFIG = {
    initialCart: [],
    renderOnInit: false,
    confirmTitle: 'Konfirmasi Transaksi',
    confirmUnit: 'porsi',
    confirmMessage: 'Simpan dan proses transaksi ini sekarang?',
    confirmButtonColor: '#198754',
    confirmButtonText: '<i class="bi bi-check2"></i> Ya, Simpan Transaksi'
};
</script>
<script src="{{ asset('js/kasir-pos.js') }}"></script>
@endpush
