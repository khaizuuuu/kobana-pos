<div class="mb-3">
    <label for="code" class="form-label fw-semibold">Kode Cabang</label>
    <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror"
           value="{{ old('code', $branch->code ?? $suggestedCode ?? '') }}" placeholder="Contoh: KBN04" maxlength="20" required>
    @error('code')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="name" class="form-label fw-semibold">Nama Cabang</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $branch->name ?? '') }}" placeholder="Contoh: Kobana Blimbing" maxlength="100" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="address" class="form-label fw-semibold">Alamat Cabang</label>
    <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror"
           value="{{ old('address', $branch->address ?? '') }}" placeholder="Alamat lengkap outlet (opsional)" maxlength="255">
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label fw-semibold">No. Telepon</label>
    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror"
           value="{{ old('phone', $branch->phone ?? '') }}" placeholder="Contoh: 081234567890 (opsional)" maxlength="30">
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
               {{ old('is_active', $branch->is_active ?? true) ? 'checked' : '' }}>
        <label class="form-check-label fw-semibold" for="is_active">Cabang Aktif</label>
    </div>
</div>
