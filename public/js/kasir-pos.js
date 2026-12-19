document.addEventListener('DOMContentLoaded', function () {
    const config = window.KOBANA_POS_CONFIG || {};
    let cart = Array.isArray(config.initialCart) ? config.initialCart : [];
    let currentTotal = 0;

    const formatRupiah = (val) => 'Rp ' + Number(val).toLocaleString('id-ID', { minimumFractionDigits: 0 });

    const cartInput = document.getElementById('cart-input');
    const cartBody = document.getElementById('cart-items-body');
    const totalItemsEl = document.getElementById('summary-total-items');
    const totalAmountEl = document.getElementById('summary-total-amount');
    const submitBtn = document.getElementById('btn-submit-order');
    const clearBtn = document.getElementById('btn-clear-cart');
    const menuSearch = document.getElementById('menu-search');

    const cashInput = document.getElementById('cash_input');
    const changeDisplay = document.getElementById('change-display');
    const cashPanel = document.getElementById('cash-panel');
    const splitPanel = document.getElementById('split-panel');
    const qrisPanel = document.getElementById('qris-panel');
    const splitQrisInput = document.getElementById('split_qris_input');
    const splitTransferInput = document.getElementById('split_transfer_input');
    const splitCashInput = document.getElementById('split_cash_input');
    const splitStatusText = document.getElementById('split-status-text');
    const splitChangeDisplay = document.getElementById('split-change-display');
    const splitFillCashBtn = document.getElementById('btn-split-fill-cash');

    function getSplitState() {
        const qris = Math.max(0, parseInt(splitQrisInput?.value) || 0);
        const transfer = Math.max(0, parseInt(splitTransferInput?.value) || 0);
        const rawCash = Math.max(0, parseInt(splitCashInput?.value) || 0);
        const nonCash = qris + transfer;
        const cashNeeded = Math.max(0, currentTotal - nonCash);
        const paidTotal = nonCash + rawCash;
        const change = nonCash <= currentTotal && cashNeeded > 0 ? Math.max(0, rawCash - cashNeeded) : 0;
        const channels = (cashNeeded > 0 ? 1 : 0) + (qris > 0 ? 1 : 0) + (transfer > 0 ? 1 : 0);

        return { qris, transfer, rawCash, nonCash, cashNeeded, paidTotal, change, channels };
    }

    function updateChange() {
        const payMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'cash';
        if (payMethod === 'cash' && cashInput && changeDisplay) {
            const paid = parseInt(cashInput.value) || 0;
            const change = paid - currentTotal;
            if (paid > 0 && change >= 0) {
                changeDisplay.textContent = formatRupiah(change);
                changeDisplay.className = 'fw-bold text-success fs-6';
            } else if (paid > 0 && change < 0) {
                changeDisplay.textContent = 'Kurang ' + formatRupiah(Math.abs(change));
                changeDisplay.className = 'fw-bold text-danger fs-6';
            } else {
                changeDisplay.textContent = 'Rp 0';
                changeDisplay.className = 'fw-bold text-primary fs-6';
            }
        } else if (payMethod === 'split' && splitStatusText && splitChangeDisplay) {
            const st = getSplitState();
            if (st.nonCash > currentTotal) {
                splitStatusText.textContent = 'QRIS + Transfer melebihi tagihan!';
                splitStatusText.className = 'fw-bold text-danger';
            } else if (currentTotal === 0) {
                splitStatusText.textContent = 'Rp 0';
                splitStatusText.className = 'fw-bold text-primary';
            } else if (st.paidTotal < currentTotal) {
                splitStatusText.textContent = 'Kurang ' + formatRupiah(currentTotal - st.paidTotal);
                splitStatusText.className = 'fw-bold text-danger';
            } else if (st.channels < 2) {
                splitStatusText.textContent = 'Minimal 2 metode aktif';
                splitStatusText.className = 'fw-bold text-warning';
            } else {
                splitStatusText.textContent = 'Lunas (' + formatRupiah(currentTotal) + ')';
                splitStatusText.className = 'fw-bold text-success';
            }
            splitChangeDisplay.textContent = formatRupiah(st.change);
        }
    }

    if (cashInput) {
        cashInput.addEventListener('input', updateChange);
    }

    document.querySelectorAll('.split-input').forEach(el => {
        el.addEventListener('input', updateChange);
    });

    document.querySelectorAll('.split-half-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const target = document.getElementById(this.dataset.target);
            if (!target) return;
            target.value = Math.floor(currentTotal / 2);
            updateChange();
        });
    });

    if (splitFillCashBtn && splitCashInput) {
        splitFillCashBtn.addEventListener('click', function () {
            const st = getSplitState();
            splitCashInput.value = st.cashNeeded;
            updateChange();
        });
    }

    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function () {
            const infoAlert = document.getElementById('noncash-info-alert');
            if (this.value === 'cash') {
                if (cashPanel) cashPanel.style.display = 'block';
                if (splitPanel) splitPanel.style.display = 'none';
                if (qrisPanel) qrisPanel.style.display = 'none';
                stopCameraStream();
            } else {
                if (cashPanel) cashPanel.style.display = 'none';
                if (splitPanel) splitPanel.style.display = this.value === 'split' ? 'block' : 'none';
                if (qrisPanel) qrisPanel.style.display = 'block';
                if (infoAlert) {
                    if (this.value === 'transfer') {
                        infoAlert.className = 'alert alert-info py-2 px-3 small mb-2';
                        infoAlert.innerHTML = '<i class="bi bi-bank me-1"></i><strong>Transfer Bank Kobana</strong><br>Pastikan dana transfer sudah masuk ke rekening sebelum menyimpan transaksi.';
                    } else if (this.value === 'split') {
                        infoAlert.className = 'alert alert-secondary py-2 px-3 small mb-2';
                        infoAlert.innerHTML = '<i class="bi bi-receipt me-1"></i><strong>Catatan &amp; Bukti Non-Tunai</strong><br>Catat referensi transfer/QRIS atau unggah bukti pembayaran bila perlu (opsional).';
                    } else {
                        infoAlert.className = 'alert alert-primary py-2 px-3 small mb-2';
                        infoAlert.innerHTML = '<i class="bi bi-qr-code me-1"></i><strong>Scan QRIS Kobana</strong><br>Tunjukkan QR Code fisik/layar ke pelanggan dan pastikan notifikasi pembayaran telah berhasil.';
                    }
                }
            }
            updateChange();
        });
    });

    document.querySelectorAll('.quick-cash-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!cashInput) return;
            const val = this.dataset.val;
            cashInput.value = val === 'exact' ? currentTotal : val;
            updateChange();
        });
    });

    function renderCart() {
        const mobileBar = document.getElementById('mobile-cart-bar');
        const mobileCount = document.getElementById('mobile-cart-count');
        const mobileTotal = document.getElementById('mobile-cart-total');

        if (cart.length === 0) {
            if (mobileBar) mobileBar.style.display = 'none';
            cartBody.innerHTML = `
                <tr id="empty-cart-row">
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="bi bi-cart-x fs-1 d-block mb-2 opacity-50"></i>
                        Keranjang masih kosong.<br><small>Pilih menu di samping untuk menambahkan.</small>
                    </td>
                </tr>`;
            currentTotal = 0;
            totalItemsEl.textContent = '0';
            totalAmountEl.textContent = 'Rp 0';
            submitBtn.disabled = true;
            clearBtn.style.display = 'none';
            cartInput.value = '[]';
            updateChange();
            return;
        }

        let totalQty = 0;
        let totalSum = 0;
        let html = '';

        cart.forEach((item, idx) => {
            totalQty += item.qty;
            totalSum += item.subtotal;

            html += `
                <tr>
                    <td>
                        <div class="fw-semibold text-dark">${item.name}</div>
                        <small class="text-muted">${formatRupiah(item.price)} x ${item.qty} ${item.discount > 0 ? '<span class="text-danger">(Disc ' + formatRupiah(item.discount) + ')</span>' : ''}</small>
                    </td>
                    <td class="text-center">
                        <div class="input-group input-group-sm">
                            <button type="button" class="btn btn-outline-secondary btn-qty-dec px-2" data-idx="${idx}">-</button>
                            <span class="form-control text-center px-1 fw-semibold bg-white">${item.qty}</span>
                            <button type="button" class="btn btn-outline-secondary btn-qty-inc px-2" data-idx="${idx}">+</button>
                        </div>
                    </td>
                    <td class="text-end fw-bold text-dark">${formatRupiah(item.subtotal)}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-item" data-idx="${idx}" title="Hapus item">
                            <i class="bi bi-x-circle-fill fs-5"></i>
                        </button>
                    </td>
                </tr>`;
        });

        currentTotal = totalSum;
        cartBody.innerHTML = html;
        totalItemsEl.textContent = totalQty;
        totalAmountEl.textContent = formatRupiah(totalSum);
        if (mobileBar && mobileCount && mobileTotal) {
            mobileBar.style.display = 'flex';
            mobileCount.textContent = totalQty;
            mobileTotal.textContent = formatRupiah(totalSum);
        }
        submitBtn.disabled = false;
        clearBtn.style.display = 'inline-block';
        cartInput.value = JSON.stringify(cart);
        updateChange();
    }

    if (config.renderOnInit) {
        renderCart();
    }

    const scrollCartBtn = document.getElementById('btn-scroll-cart');
    if (scrollCartBtn) {
        scrollCartBtn.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.getElementById('cart-section');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    // Add item to cart
    document.querySelectorAll('.btn-add-item').forEach(btn => {
        btn.addEventListener('click', function () {
            const row = this.closest('.menu-row');
            const menuId = parseInt(row.dataset.id);
            const name = row.dataset.name;
            const price = parseInt(row.dataset.price);
            const qtyInput = row.querySelector('.item-qty');
            const discountInput = row.querySelector('.item-discount');

            const qty = Math.max(1, parseInt(qtyInput.value) || 1);
            const discount = Math.max(0, parseInt(discountInput.value) || 0);
            const subtotal = Math.max(0, (price * qty) - discount);

            const existingIdx = cart.findIndex(i => i.menu_id === menuId);
            if (existingIdx >= 0) {
                cart[existingIdx].qty += qty;
                cart[existingIdx].discount += discount;
                cart[existingIdx].subtotal = Math.max(0, (price * cart[existingIdx].qty) - cart[existingIdx].discount);
            } else {
                cart.push({ menu_id: menuId, name: name, price: price, qty: qty, discount: discount, subtotal: subtotal });
            }

            qtyInput.value = 1;
            discountInput.value = 0;
            renderCart();
        });
    });

    // Cart table events
    cartBody.addEventListener('click', function (e) {
        const decBtn = e.target.closest('.btn-qty-dec');
        const incBtn = e.target.closest('.btn-qty-inc');
        const remBtn = e.target.closest('.btn-remove-item');

        if (decBtn) {
            const idx = parseInt(decBtn.dataset.idx);
            if (cart[idx].qty > 1) {
                cart[idx].qty -= 1;
                cart[idx].subtotal = Math.max(0, (cart[idx].price * cart[idx].qty) - cart[idx].discount);
            } else {
                cart.splice(idx, 1);
            }
            renderCart();
        } else if (incBtn) {
            const idx = parseInt(incBtn.dataset.idx);
            cart[idx].qty += 1;
            cart[idx].subtotal = Math.max(0, (cart[idx].price * cart[idx].qty) - cart[idx].discount);
            renderCart();
        } else if (remBtn) {
            const idx = parseInt(remBtn.dataset.idx);
            cart.splice(idx, 1);
            renderCart();
        }
    });

    // Clear cart
    clearBtn.addEventListener('click', function () {
        if (confirm('Kosongkan semua item di keranjang?')) {
            cart = [];
            if (cashInput) cashInput.value = '';
            renderCart();
        }
    });

    // Filter menu search
    if (menuSearch) {
        menuSearch.addEventListener('input', function () {
            const term = this.value.toLowerCase().trim();
            document.querySelectorAll('#menu-table tbody .menu-row').forEach(row => {
                const name = (row.dataset.name || '').toLowerCase();
                const code = (row.dataset.code || '').toLowerCase();
                row.style.display = (name.includes(term) || code.includes(term)) ? '' : 'none';
            });
        });
    }

    // QRIS Camera & Upload Logic
    const cameraStreamBox = document.getElementById('camera-stream-box');
    const cameraVideo = document.getElementById('camera-video');
    const cameraCanvas = document.getElementById('camera-canvas');
    const btnOpenCamera = document.getElementById('btn-open-camera');
    const btnSnapPhoto = document.getElementById('btn-snap-photo');
    const btnStopCamera = document.getElementById('btn-stop-camera');
    const btnPickFile = document.getElementById('btn-pick-file');
    const fileInput = document.getElementById('payment_proof_file');
    const cameraInput = document.getElementById('payment_proof_camera');
    const removeProofInput = document.getElementById('remove_payment_proof');
    const cameraErrorMsg = document.getElementById('camera-error-msg');
    const previewBox = document.getElementById('proof-preview-box');
    const previewImg = document.getElementById('proof-preview-img');
    const proofBadge = document.getElementById('proof-status-badge');
    const btnDeleteProof = document.getElementById('btn-delete-proof');

    let mediaStream = null;

    function stopCameraStream() {
        if (mediaStream) {
            mediaStream.getTracks().forEach(track => track.stop());
            mediaStream = null;
        }
        if (cameraVideo) cameraVideo.srcObject = null;
        if (cameraStreamBox) cameraStreamBox.style.display = 'none';
    }

    if (btnOpenCamera) {
        btnOpenCamera.addEventListener('click', async function () {
            cameraErrorMsg.style.display = 'none';
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                cameraErrorMsg.textContent = 'Browser tidak mendukung akses kamera langsung. Silakan gunakan tombol "Unggah File".';
                cameraErrorMsg.style.display = 'block';
                return;
            }
            try {
                mediaStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 720 } },
                    audio: false
                });
                cameraVideo.srcObject = mediaStream;
                await cameraVideo.play();
                cameraStreamBox.style.display = 'block';
            } catch (err) {
                cameraErrorMsg.textContent = 'Tidak dapat mengakses kamera (' + (err.name || 'Akses ditolak') + '). Gunakan tombol "Unggah File".';
                cameraErrorMsg.style.display = 'block';
                stopCameraStream();
            }
        });
    }

    if (btnSnapPhoto) {
        btnSnapPhoto.addEventListener('click', function () {
            if (!cameraVideo.videoWidth) return;
            cameraCanvas.width = cameraVideo.videoWidth;
            cameraCanvas.height = cameraVideo.videoHeight;
            cameraCanvas.getContext('2d').drawImage(cameraVideo, 0, 0, cameraCanvas.width, cameraCanvas.height);

            const dataUrl = cameraCanvas.toDataURL('image/jpeg', 0.85);
            cameraInput.value = dataUrl;
            if (fileInput) fileInput.value = '';
            if (removeProofInput) removeProofInput.value = '0';

            previewImg.src = dataUrl;
            if (proofBadge) proofBadge.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Foto Baru Siap';
            previewBox.style.display = 'block';
            stopCameraStream();
        });
    }

    if (btnStopCamera) {
        btnStopCamera.addEventListener('click', stopCameraStream);
    }

    if (btnPickFile && fileInput) {
        btnPickFile.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                    if (proofBadge) proofBadge.innerHTML = '<i class="bi bi-check2-circle me-1"></i>File Baru Siap';
                    previewBox.style.display = 'block';
                    cameraInput.value = '';
                    if (removeProofInput) removeProofInput.value = '0';
                    stopCameraStream();
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    if (btnDeleteProof) {
        btnDeleteProof.addEventListener('click', function () {
            cameraInput.value = '';
            if (fileInput) fileInput.value = '';
            previewImg.src = '';
            if (removeProofInput) removeProofInput.value = '1';
            previewBox.style.display = 'none';
            stopCameraStream();
        });
    }

    // Submit order confirmation
    submitBtn.addEventListener('click', function () {
        if (cart.length === 0) return;
        const totalSum = totalAmountEl.textContent;
        const totalItems = totalItemsEl.textContent;
        const payMethod = document.querySelector('input[name="payment_method"]:checked')?.value || 'cash';
        const methodLabel = payMethod === 'qris'
            ? 'QRIS'
            : (payMethod === 'transfer' ? 'Transfer Bank' : (payMethod === 'split' ? 'Split Bill' : 'Cash (Tunai)'));

        if (payMethod === 'cash' && cashInput) {
            const paid = parseInt(cashInput.value) || 0;
            if (paid > 0 && paid < currentTotal) {
                alert('Nominal uang diterima kurang dari total pembayaran (' + totalSum + ')');
                cashInput.focus();
                return;
            }
        } else if (payMethod === 'split') {
            const st = getSplitState();
            if (st.nonCash > currentTotal) {
                alert('Total pembayaran QRIS + Transfer melebihi total tagihan (' + totalSum + ')');
                return;
            }
            if (st.paidTotal < currentTotal) {
                alert('Nominal Split Bill kurang ' + formatRupiah(currentTotal - st.paidTotal) + ' dari total tagihan.');
                if (splitCashInput) splitCashInput.focus();
                return;
            }
            if (st.channels < 2) {
                alert('Isi minimal 2 metode pembayaran yang berbeda untuk Split Bill.');
                return;
            }
        }

        if (window.Swal) {
            Swal.fire({
                title: config.confirmTitle || 'Konfirmasi Transaksi',
                html: `
                    <div class="text-start p-2 bg-light rounded small">
                        <div class="mb-1">Item: <strong>${totalItems} ${config.confirmUnit || 'porsi'}</strong></div>
                        <div class="mb-1">Total: <strong class="text-success fs-6">${totalSum}</strong></div>
                        <div class="mb-1">Metode: <span class="badge bg-primary">${methodLabel}</span></div>
                    </div>
                    <div class="mt-2">${config.confirmMessage || 'Simpan dan proses transaksi ini sekarang?'}</div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: config.confirmButtonColor || '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: config.confirmButtonText || '<i class="bi bi-check2"></i> Ya, Simpan Transaksi',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('transaction-form').submit();
                }
            });
        } else if (confirm(`Simpan transaksi [${methodLabel}] sebesar ${totalSum}?`)) {
            document.getElementById('transaction-form').submit();
        }
    });
});
