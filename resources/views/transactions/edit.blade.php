@extends('layouts.app')

@section('title', 'Edit Transaksi ' . $transaction->transaction_code)
@section('page-title', 'Edit Transaksi: ' . $transaction->transaction_code)

@section('content')
<form id="transaction-form" method="POST" action="{{ route('transactions.update', $transaction) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <input type="hidden" name="cart" id="cart-input" value="[]" />

    <!-- Bar Informasi Cabang & Kasir -->
    <div class="card shadow-sm mb-4 border-start border-4 border-danger">
        <div class="card-body py-2 px-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div class="d-flex align-items-center gap-2 flex-grow-1 min-w-0">
                <span class="badge bg-danger p-2 flex-shrink-0"><i class="bi bi-shop fs-6"></i></span>
                <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1 min-w-0">
                    <label for="branch_select" class="fw-bold text-dark small mb-0 text-nowrap">Cabang Transaksi:</label>
                    <select name="branch_id" id="branch_select" class="form-select form-select-sm flex-grow-1" style="max-width: 280px;">
                        <option value="">-- Tanpa Cabang (Pusat / Global) --</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}" {{ old('branch_id', $transaction->branch_id) == $b->id ? 'selected' : '' }}>
                                {{ $b->name }} ({{ $b->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="text-md-end small text-muted">
                Kasir Pembuat: <strong class="text-dark">{{ $transaction->creator?->name ?? 'Kasir' }}</strong>
            </div>
        </div>
    </div>

    <div class="row g-4">
        @include('transactions._menu_selector', [
            'menuTitle' => 'Pilih Menu',
            'menuEmptyText' => 'Tidak ada master menu.',
        ])

        <!-- Keranjang Belanja -->
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h6 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-cart3 text-primary"></i> Keranjang Transaksi (Edit)
                    </h6>
                    <button type="button" class="btn btn-outline-danger btn-sm" id="btn-clear-cart">
                        <i class="bi bi-trash"></i> Kosongkan
                    </button>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 340px; overflow-y: auto;">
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
                                        Keranjang masih kosong.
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

                    @include('transactions._payment_panel', ['transaction' => $transaction])

                    <div class="d-flex gap-2">
                        <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-outline-secondary flex-fill">
                            Batal
                        </a>
                        <button type="button" class="btn btn-primary flex-fill fw-semibold shadow-sm" id="btn-submit-order">
                            <i class="bi bi-check2 me-1"></i> Update Transaksi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
window.KOBANA_POS_CONFIG = {
    initialCart: @json($existingItems ?? []),
    renderOnInit: true,
    confirmTitle: 'Konfirmasi Update Transaksi',
    confirmUnit: 'item',
    confirmMessage: 'Simpan perubahan transaksi ini sekarang?',
    confirmButtonColor: '#0d6efd',
    confirmButtonText: '<i class="bi bi-check2"></i> Ya, Update Transaksi'
};
</script>
<script src="{{ asset('js/kasir-pos.js') }}"></script>
@endpush
