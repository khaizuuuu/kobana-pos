@php
    $selectedMethod = old('payment_method', $transaction->payment_method ?? 'cash');
    $cashVal = old('cash_amount', isset($transaction) ? (int) $transaction->cash_amount : '');
    $splitCashVal = old('split_cash_amount', isset($transaction) && $selectedMethod === 'split' ? (int) $transaction->cash_amount : 0);
    $splitQrisVal = old('split_qris_amount', isset($transaction) ? (int) $transaction->split_qris_amount : 0);
    $splitTransferVal = old('split_transfer_amount', isset($transaction) ? (int) $transaction->split_transfer_amount : 0);
    $noteVal = old('payment_note', isset($transaction) && in_array($transaction->payment_method, ['qris', 'transfer', 'split']) ? $transaction->payment_note : '');
    $hasNonCashPanel = in_array($selectedMethod, ['qris', 'transfer', 'split'], true);
@endphp

<!-- Pilihan Metode Pembayaran -->
<div class="mb-3 border rounded-3 p-3 bg-white">
    <label class="form-label fw-bold small text-dark d-block mb-2">
        <i class="bi bi-credit-card-2-front text-primary me-1"></i>Metode Pembayaran
    </label>
    <div class="row g-2 mb-3">
        <div class="col-6 col-sm-3">
            <input type="radio" class="btn-check" name="payment_method" id="pay-cash" value="cash" {{ $selectedMethod === 'cash' ? 'checked' : '' }} autocomplete="off">
            <label class="btn btn-outline-success btn-sm w-100 py-2 text-center" for="pay-cash">
                <i class="bi bi-cash-stack d-block fs-5 mb-1"></i>
                <span class="small fw-semibold">Cash</span>
            </label>
        </div>
        <div class="col-6 col-sm-3">
            <input type="radio" class="btn-check" name="payment_method" id="pay-qris" value="qris" {{ $selectedMethod === 'qris' ? 'checked' : '' }} autocomplete="off">
            <label class="btn btn-outline-primary btn-sm w-100 py-2 text-center" for="pay-qris">
                <i class="bi bi-qr-code-scan d-block fs-5 mb-1"></i>
                <span class="small fw-semibold">QRIS</span>
            </label>
        </div>
        <div class="col-6 col-sm-3">
            <input type="radio" class="btn-check" name="payment_method" id="pay-transfer" value="transfer" {{ $selectedMethod === 'transfer' ? 'checked' : '' }} autocomplete="off">
            <label class="btn btn-outline-info btn-sm w-100 py-2 text-center" for="pay-transfer">
                <i class="bi bi-bank d-block fs-5 mb-1"></i>
                <span class="small fw-semibold">Transfer</span>
            </label>
        </div>
        <div class="col-6 col-sm-3">
            <input type="radio" class="btn-check" name="payment_method" id="pay-split" value="split" {{ $selectedMethod === 'split' ? 'checked' : '' }} autocomplete="off">
            <label class="btn btn-outline-warning btn-sm w-100 py-2 text-center text-dark" for="pay-split">
                <i class="bi bi-columns-gap d-block fs-5 mb-1"></i>
                <span class="small fw-semibold">Split Bill</span>
            </label>
        </div>
    </div>

    <!-- Opsi Pembayaran Tunai (Cash) -->
    <div id="cash-panel" style="{{ $selectedMethod === 'cash' ? '' : 'display: none;' }}">
        <label class="form-label small fw-semibold text-muted mb-1">Uang Tunai Diterima (Rp)</label>
        <input type="number" name="cash_amount" id="cash_input" class="form-control form-control-sm mb-2 fw-bold" value="{{ $cashVal }}" placeholder="Contoh: 50000" min="0">
        <div class="d-flex gap-1 mb-2 flex-wrap">
            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 small quick-cash-btn" data-val="exact">Uang Pas</button>
            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 small quick-cash-btn" data-val="20000">20rb</button>
            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 small quick-cash-btn" data-val="50000">50rb</button>
            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 small quick-cash-btn" data-val="100000">100rb</button>
        </div>
        <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light border">
            <span class="small text-muted fw-semibold">Kembalian:</span>
            <span class="fw-bold text-primary fs-6" id="change-display">Rp {{ isset($transaction) ? number_format($transaction->change_amount ?? 0, 0, ',', '.') : '0' }}</span>
        </div>
    </div>

    <!-- Opsi Split Bill (Campuran Cash / QRIS / Transfer) -->
    <div id="split-panel" class="mb-2" style="{{ $selectedMethod === 'split' ? '' : 'display: none;' }}">
        <div class="alert alert-warning py-2 px-3 small mb-2">
            <i class="bi bi-columns-gap me-1"></i><strong>Split Bill (Gabungan)</strong> — Masukkan nominal minimal 2 metode pembayaran.
        </div>
        <div class="row g-2 mb-2">
            <div class="col-12 col-sm-6">
                <label class="form-label small fw-semibold text-primary mb-1">QRIS (Rp)</label>
                <div class="input-group input-group-sm">
                    <input type="number" name="split_qris_amount" id="split_qris_input" class="form-control fw-bold split-input" value="{{ $splitQrisVal }}" min="0" step="1000">
                    <button type="button" class="btn btn-outline-primary split-half-btn" data-target="split_qris_input" title="Isi 50% tagihan">50%</button>
                </div>
            </div>
            <div class="col-12 col-sm-6">
                <label class="form-label small fw-semibold text-info-emphasis mb-1">Transfer Bank (Rp)</label>
                <div class="input-group input-group-sm">
                    <input type="number" name="split_transfer_amount" id="split_transfer_input" class="form-control fw-bold split-input" value="{{ $splitTransferVal }}" min="0" step="1000">
                    <button type="button" class="btn btn-outline-info split-half-btn" data-target="split_transfer_input" title="Isi 50% tagihan">50%</button>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold text-success mb-1">Cash / Tunai Diterima (Rp)</label>
                <div class="input-group input-group-sm">
                    <input type="number" name="split_cash_amount" id="split_cash_input" class="form-control fw-bold split-input" value="{{ $splitCashVal }}" min="0" step="1000">
                    <button type="button" class="btn btn-outline-success" id="btn-split-fill-cash">Isi Sisa</button>
                </div>
            </div>
        </div>
        <div class="p-2 rounded bg-light border small">
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted fw-semibold">Status Split:</span>
                <span class="fw-bold text-primary" id="split-status-text">Rp 0</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-1">
                <span class="text-muted fw-semibold">Kembalian Cash:</span>
                <span class="fw-bold text-success" id="split-change-display">Rp {{ isset($transaction) && $selectedMethod === 'split' ? number_format($transaction->change_amount ?? 0, 0, ',', '.') : '0' }}</span>
            </div>
        </div>
    </div>

    <!-- Opsi QRIS / Transfer Bank / Lampiran Split -->
    <div id="qris-panel" style="{{ $hasNonCashPanel ? '' : 'display: none;' }}">
        <div id="noncash-info-alert" class="alert {{ $selectedMethod === 'transfer' ? 'alert-info' : ($selectedMethod === 'split' ? 'alert-secondary' : 'alert-primary') }} py-2 px-3 small mb-2">
            @if($selectedMethod === 'transfer')
                <i class="bi bi-bank me-1"></i><strong>Transfer Bank Kobana</strong><br>
                Pastikan dana transfer sudah masuk ke rekening sebelum menyimpan transaksi.
            @elseif($selectedMethod === 'split')
                <i class="bi bi-receipt me-1"></i><strong>Catatan &amp; Bukti Non-Tunai</strong><br>
                Catat referensi transfer/QRIS atau unggah bukti pembayaran bila perlu (opsional).
            @else
                <i class="bi bi-qr-code me-1"></i><strong>Scan QRIS Kobana</strong><br>
                Tunjukkan QR Code fisik/layar ke pelanggan dan pastikan notifikasi pembayaran telah berhasil.
            @endif
        </div>
        <input type="text" name="payment_note" id="qris_ref" class="form-control form-control-sm mb-2" value="{{ $noteVal }}" placeholder="No. Referensi / Nama Pengirim / RRN (opsional)">

        <!-- Bukti Foto QRIS / Transfer (Kamera / File) -->
        <div class="border rounded-2 p-2 bg-light">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-bold text-dark">
                    <i class="bi bi-camera me-1 text-primary"></i> Foto Bukti QRIS / Transfer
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
            @if(isset($transaction))
                <input type="hidden" name="remove_payment_proof" id="remove_payment_proof" value="0">
            @endif

            <!-- Alert Feedback -->
            <div id="camera-error-msg" class="alert alert-warning py-1 px-2 small mb-2" style="display: none;"></div>

            <!-- Preview Image Box -->
            <div id="proof-preview-box" class="text-center p-2 border rounded bg-white" style="{{ isset($transaction) && $transaction->payment_proof ? '' : 'display: none;' }}">
                <img id="proof-preview-img" src="{{ isset($transaction) ? ($transaction->payment_proof_url ?? '') : '' }}" alt="Bukti Pembayaran" class="img-thumbnail mb-2" style="max-height: 140px; object-fit: contain;">
                <div class="d-flex justify-content-center align-items-center gap-2">
                    <span class="badge bg-success-subtle text-success small" id="proof-status-badge"><i class="bi bi-check2-circle me-1"></i>{{ isset($transaction) && $transaction->payment_proof ? 'Foto Tersimpan' : 'Foto Siap' }}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 small" id="btn-delete-proof">
                        <i class="bi bi-trash"></i> {{ isset($transaction) ? 'Hapus Foto' : 'Hapus' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
