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

                    <!-- Pilihan Metode Pembayaran -->
                    <div class="mb-3 border rounded-3 p-3 bg-white">
                        <label class="form-label fw-bold small text-dark d-block mb-2">
                            <i class="bi bi-credit-card-2-front text-primary me-1"></i>Metode Pembayaran
                        </label>
                        <div class="row g-2 mb-3">
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="pay-cash" value="cash" {{ old('payment_method', $transaction->payment_method ?? 'cash') === 'cash' ? 'checked' : '' }} autocomplete="off">
                                <label class="btn btn-outline-success btn-sm w-100 py-2 text-center" for="pay-cash">
                                    <i class="bi bi-cash-stack d-block fs-5 mb-1"></i>
                                    <span class="small fw-semibold">Cash</span>
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="pay-qris" value="qris" {{ old('payment_method', $transaction->payment_method) === 'qris' ? 'checked' : '' }} autocomplete="off">
                                <label class="btn btn-outline-primary btn-sm w-100 py-2 text-center" for="pay-qris">
                                    <i class="bi bi-qr-code-scan d-block fs-5 mb-1"></i>
                                    <span class="small fw-semibold">QRIS</span>
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="pay-transfer" value="transfer" {{ old('payment_method', $transaction->payment_method) === 'transfer' ? 'checked' : '' }} autocomplete="off">
                                <label class="btn btn-outline-info btn-sm w-100 py-2 text-center" for="pay-transfer">
                                    <i class="bi bi-bank d-block fs-5 mb-1"></i>
                                    <span class="small fw-semibold">Transfer</span>
                                </label>
                            </div>
                        </div>

                        <!-- Opsi Pembayaran Tunai (Cash) -->
                        <div id="cash-panel" style="{{ old('payment_method', $transaction->payment_method ?? 'cash') === 'cash' ? '' : 'display: none;' }}">
                            <label class="form-label small fw-semibold text-muted mb-1">Uang Tunai Diterima (Rp)</label>
                            <input type="number" name="cash_amount" id="cash_input" class="form-control form-control-sm mb-2 fw-bold" value="{{ old('cash_amount', (int)$transaction->cash_amount) }}" placeholder="Contoh: 50000" min="0">
                            <div class="d-flex gap-1 mb-2 flex-wrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 small quick-cash-btn" data-val="exact">Uang Pas</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 small quick-cash-btn" data-val="20000">20rb</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 small quick-cash-btn" data-val="50000">50rb</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 small quick-cash-btn" data-val="100000">100rb</button>
                            </div>
                            <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
                                <span class="small text-muted fw-semibold">Kembalian:</span>
                                <span class="fw-bold text-primary fs-6" id="change-display">Rp {{ number_format($transaction->change_amount ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Opsi QRIS / Transfer Bank -->
                        <div id="qris-panel" style="{{ in_array(old('payment_method', $transaction->payment_method), ['qris', 'transfer']) ? '' : 'display: none;' }}">
                            <div id="noncash-info-alert" class="alert {{ old('payment_method', $transaction->payment_method) === 'transfer' ? 'alert-info' : 'alert-primary' }} py-2 px-3 small mb-2">
                                @if(old('payment_method', $transaction->payment_method) === 'transfer')
                                    <i class="bi bi-bank me-1"></i><strong>Transfer Bank Kobana</strong><br>
                                    Pastikan dana transfer sudah masuk ke rekening sebelum menyimpan transaksi.
                                @else
                                    <i class="bi bi-qr-code me-1"></i><strong>Scan QRIS Kobana</strong><br>
                                    Tunjukkan QR Code fisik/layar ke pelanggan dan pastikan notifikasi pembayaran telah berhasil.
                                @endif
                            </div>
                            <input type="text" name="payment_note" id="qris_ref" class="form-control form-control-sm mb-2" value="{{ old('payment_note', in_array($transaction->payment_method, ['qris', 'transfer']) ? $transaction->payment_note : '') }}" placeholder="No. Referensi / Nama Pengirim / RRN (opsional)">

                            <!-- Bukti Foto QRIS (Kamera / File) -->
                            <div class="border rounded-2 p-2 bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-bold text-dark">
                                        <i class="bi bi-camera me-1 text-primary"></i> Foto Bukti QRIS
                                    </span>
                                    <span class="badge bg-secondary-subtle text-muted" style="font-size: 10px;">Opsional</span>
                                </div>

                                <!-- Camera Streaming Container -->
                                <div id="camera-stream-box" class="mb-2 text-center" style="display: none;">
                                    <video id="camera-video" playsinline autoplay muted class="w-100 rounded border bg-dark" style="max-height: 200px; object-fit: cover;"></video>
                                    <canvas id="camera-canvas" class="d-none"></canvas>
                                    <div class="d-flex justify-content-center gap-2 mt-2">
                                        <button type="button" class="btn btn-sm btn-primary" id="btn-snap-photo">
                                            <i class="bi bi-camera-fill me-1"></i> Ambil Foto
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-stop-camera">
                                            Batal
                                        </button>
                                    </div>
                                </div>

                                <!-- Buttons to Trigger Camera / Upload -->
                                <div id="camera-buttons-group" class="d-flex gap-2 mb-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary flex-fill" id="btn-open-camera">
                                        <i class="bi bi-camera-fill me-1"></i> Buka Kamera
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary flex-fill" id="btn-pick-file">
                                        <i class="bi bi-upload me-1"></i> Unggah File
                                    </button>
                                </div>

                                <!-- Inputs (Hidden) -->
                                <input type="hidden" name="payment_proof_camera" id="payment_proof_camera">
                                <input type="file" name="payment_proof_file" id="payment_proof_file" class="d-none" accept="image/*" capture="environment">
                                <input type="hidden" name="remove_payment_proof" id="remove_payment_proof" value="0">

                                <!-- Alert Feedback -->
                                <div id="camera-error-msg" class="alert alert-warning py-1 px-2 small mb-2" style="display: none;"></div>

                                <!-- Preview Image Box -->
                                <div id="proof-preview-box" class="text-center p-2 border rounded bg-white" style="{{ $transaction->payment_proof ? '' : 'display: none;' }}">
                                    <img id="proof-preview-img" src="{{ $transaction->payment_proof_url ?? '' }}" alt="Bukti QRIS" class="img-thumbnail mb-2" style="max-height: 140px; object-fit: contain;">
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        <span class="badge bg-success-subtle text-success small" id="proof-status-badge"><i class="bi bi-check2-circle me-1"></i>{{ $transaction->payment_proof ? 'Foto Tersimpan' : 'Foto Siap' }}</span>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 small" id="btn-delete-proof">
                                            <i class="bi bi-trash"></i> Hapus Foto
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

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
