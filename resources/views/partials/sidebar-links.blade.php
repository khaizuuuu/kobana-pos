<div class="sidebar-heading">Utama</div>
<a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
    <i class="bi bi-grid-1x2-fill"></i>
    <span>Dashboard</span>
</a>

<div class="sidebar-heading">Transaksi</div>
@if(in_array(auth()->user()?->role, ['admin', 'kasir']))
<a href="{{ route('transactions.create') }}" class="nav-link {{ request()->routeIs('transactions.create') ? 'active' : '' }}">
    <i class="bi bi-cart-plus-fill"></i>
    <span>Kasir / Input Transaksi</span>
</a>
@endif
<a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.index') || request()->routeIs('transactions.show') || request()->routeIs('transactions.edit') ? 'active' : '' }}">
    <i class="bi bi-receipt"></i>
    <span>Riwayat Transaksi</span>
</a>
<a href="{{ route('belanja-harian.index') }}" class="nav-link {{ request()->routeIs('belanja-harian.*') || (request()->routeIs('operational-cash.*') && request('mode', request('type')) === 'pengeluaran') ? 'active' : '' }}">
    <i class="bi bi-cart-dash-fill"></i>
    <span>Belanja Harian</span>
</a>
<a href="{{ route('tabungan.index') }}" class="nav-link {{ request()->routeIs('tabungan.*') || (request()->routeIs('operational-cash.*') && request('mode', request('type')) === 'tabungan') ? 'active' : '' }}">
    <i class="bi bi-piggy-bank-fill"></i>
    <span>Tabungan</span>
</a>

<div class="sidebar-heading">Master Data</div>
<a href="{{ route('menus.index') }}" class="nav-link {{ request()->routeIs('menus.*') ? 'active' : '' }}">
    <i class="bi bi-cup-hot-fill"></i>
    <span>Master Menu</span>
</a>
<a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
    <i class="bi bi-tags-fill"></i>
    <span>Master Kategori</span>
</a>
@if(in_array(auth()->user()?->role, ['admin', 'owner']))
<a href="{{ route('branches.index') }}" class="nav-link {{ request()->routeIs('branches.*') ? 'active' : '' }}">
    <i class="bi bi-shop"></i>
    <span>Manajemen Cabang</span>
</a>
@endif

@if(in_array(auth()->user()?->role, ['admin', 'owner']))
<div class="sidebar-heading">Laporan & Data</div>
<a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-bar-graph-fill"></i>
    <span>Laporan Penjualan</span>
</a>
@endif

@if(auth()->user()?->role === 'admin')
<a href="{{ route('imports.index') }}" class="nav-link {{ request()->routeIs('imports.*') ? 'active' : '' }}">
    <i class="bi bi-cloud-arrow-up-fill"></i>
    <span>Impor Dataset</span>
</a>
<div class="sidebar-heading">Sistem</div>
<a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
    <i class="bi bi-people-fill"></i>
    <span>Manajemen User</span>
</a>
@endif
