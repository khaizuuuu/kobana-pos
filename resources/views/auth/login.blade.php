@extends('layouts.guest')

@section('title', 'Login Sistem')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5 col-xl-4">
        <div class="card login-card border-0 bg-white">
            <div class="login-header">
                <img src="{{ asset('images/neo-kobana-logo.jpg') }}" alt="Neo Kobana Fried Chicken Barbeque" class="img-fluid mx-auto d-block" style="max-height: 145px; width: auto; object-fit: contain;">
                <p class="small fw-semibold text-dark text-opacity-75 mb-0 mt-2">Sistem POS</p>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-dark">Email Pengguna</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope-fill"></i></span>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="nama@kobana.test" required autofocus>
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold text-dark">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="remember">
                                Ingat Saya
                            </label>
                        </div>
                    </div>

                    @if(isset($branches) && $branches->isNotEmpty())
                    <div class="mb-3">
                        <label for="login_branch_id" class="form-label small fw-semibold text-dark mb-1">
                            <i class="bi bi-shop text-danger me-1"></i> Cabang Tugas Shift (Rolling Staff)
                        </label>
                        <select name="login_branch_id" id="login_branch_id" class="form-select form-select-sm">
                            <option value="">-- Sesuai Cabang Default Akun --</option>
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}" {{ old('login_branch_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->name }} ({{ $b->code }})
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text" style="font-size: 0.72rem;">Khusus kasir rolling: pilih cabang tempat bertugas hari ini.</div>
                    </div>
                    @endif

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
                    </button>
                </form>

                <div class="mt-4 pt-3 border-top text-center">
                    <div class="text-muted small mb-2">Akun Demo Default:</div>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <span class="badge bg-light text-dark border small" role="button" onclick="fillDemo('admin@kobana.test', 'admin123')">
                            Admin (admin@kobana.test)
                        </span>
                        <span class="badge bg-light text-dark border small" role="button" onclick="fillDemo('kasir@kobana.test', 'kasir123')">
                            Kasir (kasir@kobana.test)
                        </span>
                        <span class="badge bg-light text-dark border small" role="button" onclick="fillDemo('owner@kobana.test', 'owner123')">
                            Owner (owner@kobana.test)
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function fillDemo(email, pass) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = pass;
}
</script>
@endsection
