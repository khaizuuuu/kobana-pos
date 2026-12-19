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

<div class="mb-3">
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
               {{ old('is_active', $branch->is_active ?? true) ? 'checked' : '' }}>
        <label class="form-check-label fw-semibold" for="is_active">Cabang Aktif</label>
    </div>
</div>

@if(isset($users) && $users->isNotEmpty())
@php
    $selectedUserIds = array_map('intval', old('user_ids', isset($branch) ? $users->where('branch_id', $branch->id)->pluck('id')->all() : []));
@endphp
<input type="hidden" name="sync_users" value="1">
<div class="mb-4">
    <label class="form-label fw-semibold d-flex justify-content-between align-items-center flex-wrap gap-1">
        <span>Kasir Default di Cabang Ini (Opsional)</span>
        <small class="text-muted fw-normal">Centang kasir jika cabang ini adalah cabang utamanya</small>
    </label>
    <div class="border rounded p-2 bg-light" style="max-height: 210px; overflow-y: auto;">
        @foreach($users as $u)
            <div class="form-check py-1 border-bottom border-light-subtle">
                <input class="form-check-input" type="checkbox" name="user_ids[]" value="{{ $u->id }}" id="branch_user_{{ $u->id }}"
                       {{ in_array($u->id, $selectedUserIds, true) ? 'checked' : '' }}>
                <label class="form-check-label d-flex justify-content-between align-items-center gap-2 w-100" for="branch_user_{{ $u->id }}">
                    <span>
                        <span class="fw-semibold">{{ $u->name }}</span>
                        <span class="badge badge-role-{{ $u->role }} ms-1" style="font-size: 0.65rem;">{{ ucfirst($u->role) }}</span>
                    </span>
                    @if($u->branch && (!isset($branch) || $u->branch_id !== $branch->id))
                        <small class="text-muted">(Cabang utama saat ini: {{ $u->branch->name }})</small>
                    @endif
                </label>
            </div>
        @endforeach
    </div>
    <small class="text-muted d-block mt-1">
        Admin &amp; Owner otomatis bisa melihat semua cabang. Kasir yang di-rolling tetap bebas memilih cabang tugasnya saat login atau dari menu atas. Jumlah transaksi (<code>trx</code>) mengikuti riwayat penjualan asli cabang.
    </small>
</div>
@endif
