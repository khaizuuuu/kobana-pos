<div class="row g-3 mb-3">
    <div class="col-md-7">
        <label for="name" class="form-label fw-semibold">{{ $isTabungan ? 'Keterangan Tabungan' : 'Nama Barang / Keperluan' }} <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $cash?->name) }}"
               placeholder="{{ $isTabungan ? 'Contoh: Setoran omzet harian / Tabungan brankas' : 'Contoh: Beras 10kg / Gas 3kg / Kantong kresek' }}"
               required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-5">
        <label for="category" class="form-label fw-semibold">Kategori</label>
        <input type="text" name="category" id="category" class="form-control @error('category') is-invalid @enderror"
               list="category-list"
               value="{{ old('category', $cash?->category ?? ($isTabungan ? 'Tabungan Harian' : '')) }}"
               placeholder="Pilih / ketik kategori">
        <datalist id="category-list">
            @if(!$isTabungan)
                <option value="Bahan Baku">
                <option value="Gas & Energi">
                <option value="Kemasan & Plastik">
                <option value="Kebersihan & Sanitasi">
                <option value="Operasional Warung">
            @endif
            @if(!$isBelanja)
                <option value="Tabungan Harian">
                <option value="Setoran Omzet">
                <option value="Cadangan Kas">
            @endif
        </datalist>
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="amount" class="form-label fw-semibold">Nominal Uang (Rp) <span class="text-danger">*</span></label>
    <div class="input-group">
        <span class="input-group-text bg-white fw-bold">Rp</span>
        <input type="number" name="amount" id="amount" class="form-control form-control-lg fw-bold text-dark @error('amount') is-invalid @enderror"
               value="{{ old('amount', $cash?->amount) }}" placeholder="Contoh: 35000" min="1" step="1" required>
    </div>
    @error('amount')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="notes" class="form-label fw-semibold">{{ $isTabungan ? 'Catatan / Tempat Simpan (Opsional)' : 'Catatan / Tempat Pembelian (Opsional)' }}</label>
    <textarea name="notes" id="notes" class="form-control" rows="2"
              placeholder="{{ $isTabungan ? 'Contoh: Disimpan di brankas / Transfer ke owner' : 'Contoh: Beli di Toko Sembako Makmur / Agen Gas' }}">{{ old('notes', $cash?->notes) }}</textarea>
</div>
