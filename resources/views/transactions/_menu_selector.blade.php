        <!-- Daftar Menu -->
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                    <h6 class="m-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-cup-hot-fill text-danger"></i> {{ $menuTitle ?? 'Pilih Menu Aktif' }}
                    </h6>
                    <div class="input-group input-group-sm w-100" style="max-width: 250px;">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" id="menu-search" class="form-control" placeholder="Cari nama/kode menu...">
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0" id="menu-table">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th style="width: 75px;">Kode</th>
                                    <th>Menu</th>
                                    <th>Harga</th>
                                    <th style="width: 80px;" class="text-center">Qty</th>
                                    <th style="width: 100px;" class="text-center">Diskon</th>
                                    <th style="width: 90px;" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($menus as $menu)
                                    <tr class="menu-row" data-id="{{ $menu->id }}" data-code="{{ $menu->code }}" data-name="{{ $menu->name }}" data-price="{{ $menu->price }}">
                                        <td><span class="badge bg-dark">{{ $menu->code }}</span></td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $menu->name }}</div>
                                            <small class="text-muted">{{ $menu->category?->name ?? 'Menu' }}</small>
                                        </td>
                                        <td class="fw-bold text-success">@rupiah($menu->price)</td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm text-center item-qty" style="min-width: 64px;" value="1" min="1" max="999">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm text-end item-discount" style="min-width: 84px;" value="0" min="0" step="500" placeholder="Rp">
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-primary btn-add-item">
                                                <i class="bi bi-plus-lg"></i> Tambah
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="bi bi-cup-hot fs-3 d-block mb-1"></i> {{ $menuEmptyText ?? 'Tidak ada menu aktif. Silakan tambahkan menu terlebih dahulu di Master Menu.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
