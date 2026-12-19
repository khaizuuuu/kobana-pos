<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Neo Kobana</title>
    <link rel="icon" type="image/png" href="{{ asset('images/neo-kobana-icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/neo-kobana-icon.png') }}">

    <!-- Bootstrap 5 & Bootstrap Icons via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar Desktop -->
        <div id="sidebar-wrapper" class="d-none d-lg-block">
            <div class="brand-section">
                <div class="brand-title">
                    <a href="{{ route('dashboard') }}" class="brand-logo-card" aria-label="Neo Kobana POS">
                        <img src="{{ asset('images/neo-kobana-logo.jpg') }}" alt="Neo Kobana Fried Chicken Barbeque" class="brand-logo">
                    </a>
                </div>
            </div>
            
            <div class="sidebar-menu">
                @include('partials.sidebar-links')
            </div>
        </div>

        <!-- Sidebar Mobile (Offcanvas) -->
        <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="offcanvasSidebar">
            <div class="offcanvas-header brand-section gap-2">
                <a href="{{ route('dashboard') }}" class="brand-logo-card" aria-label="Neo Kobana POS">
                    <img src="{{ asset('images/neo-kobana-logo.jpg') }}" alt="Neo Kobana Fried Chicken Barbeque" class="brand-logo">
                </a>
                <button type="button" class="btn-close btn-close-white flex-shrink-0" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body sidebar-menu p-2">
                @include('partials.sidebar-links')
            </div>
        </div>

        <!-- Page Content Wrapper -->
        <div id="page-content-wrapper">
            <!-- Top Navbar -->
            <nav class="navbar main-navbar d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2 gap-sm-3 min-w-0">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none px-2 py-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-label="Toggle navigation">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h5 class="m-0 fw-bold text-dark text-truncate" style="font-size: clamp(0.95rem, 3.2vw, 1.25rem);">@yield('page-title', 'Kobana Fried Chicken')</h5>
                </div>

                <div class="d-flex align-items-center gap-2 gap-sm-3 flex-shrink-0">
                    @auth
                        @if(auth()->user()->isKasir())
                            @php
                                $navBranches = \App\Models\Branch::where('is_active', true)->orderBy('name')->get();
                                $activeNavBranchId = auth()->user()->effectiveBranchId();
                            @endphp
                            @if($navBranches->isNotEmpty())
                                <form action="{{ route('profile.switch-branch') }}" method="POST" class="d-flex align-items-center" title="Ganti Cabang Shift Rolling">
                                    @csrf
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-warning-subtle border-warning text-dark px-2">
                                            <i class="bi bi-shop"></i>
                                        </span>
                                        <select name="branch_id" class="form-select form-select-sm border-warning fw-semibold" style="max-width: 155px;" onchange="this.form.submit()" aria-label="Cabang Shift Aktif">
                                            @if(!$activeNavBranchId)
                                                <option value="">Pilih Cabang...</option>
                                            @endif
                                            @foreach($navBranches as $nb)
                                                <option value="{{ $nb->id }}" {{ $activeNavBranchId == $nb->id ? 'selected' : '' }}>
                                                    {{ $nb->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </form>
                            @endif
                        @endif
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2 border px-2 py-1" type="button" data-bs-toggle="dropdown">
                                <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="text-start d-none d-sm-block">
                                    <div class="fw-semibold lh-1" style="font-size: 0.85rem;">{{ auth()->user()->name }}</div>
                                    <span class="badge badge-role-{{ auth()->user()->role }} mt-1" style="font-size: 0.65rem;">
                                        {{ ucfirst(auth()->user()->role) }}
                                    </span>
                                </div>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <li class="dropdown-header">Login sebagai <strong>{{ auth()->user()->email }}</strong></li>
                                <li><a class="dropdown-item" href="{{ route('profile.password') }}"><i class="bi bi-key me-2"></i> Ganti Password</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger" data-confirm data-confirm-title="Konfirmasi Keluar" data-confirm-message="Apakah Anda yakin ingin keluar dari sistem?" data-confirm-btn="Ya, Logout">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    @endauth
                </div>
            </nav>

            <!-- Main Content Body -->
            <main class="main-container">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-top py-3 px-4 text-center text-muted" style="font-size: 0.85rem;">
                &copy; {{ date('Y') }} Neo Kobana Fried Chicken Barbeque — Sistem Informasi Penjualan POS
            </footer>
        </div>
    </div>

    <!-- Scripts via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    @include('partials.swal')
    @stack('scripts')
</body>
</html>
