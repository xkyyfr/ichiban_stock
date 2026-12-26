@extends('layout')
@section('judul', 'Login Admin — Ichiban Stock')

@section('isi')
<div class="jp-card overflow-hidden w-100" style="max-width: 920px;">
    <div class="row g-0">
        {{-- Panel Kiri: Nuansa Jepang --}}
        <div class="col-md-6 login-hero d-none d-md-flex flex-column justify-content-between p-5">
            <div>
                <span class="badge rounded-pill px-3 py-2 mb-3 badge-tipis">
                    <i class="bi bi-flower1 me-1"></i> Japanese Food Inventory
                </span>
                <h2 class="fw-bold mb-3" style="color: var(--jp-brown); line-height: 1.25;">
                    Kelola Stok Produk Jepang Lebih Rapi
                </h2>
                <p class="mb-0" style="color: var(--jp-muted); font-size: 0.95rem;">
                    Pantau ketersediaan mie &amp; ramen, bahan sushi &amp; bento, bumbu, minuman, hingga snack dalam satu sistem.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2 pt-4">
                <span class="badge bg-white text-dark border rounded-pill px-3 py-2 shadow-sm">Mie &amp; Ramen</span>
                <span class="badge bg-white text-dark border rounded-pill px-3 py-2 shadow-sm">Sushi &amp; Bento</span>
                <span class="badge bg-white text-dark border rounded-pill px-3 py-2 shadow-sm">Bumbu &amp; Saus</span>
                <span class="badge bg-white text-dark border rounded-pill px-3 py-2 shadow-sm">Minuman</span>
                <span class="badge bg-white text-dark border rounded-pill px-3 py-2 shadow-sm">Snack</span>
            </div>
        </div>

        {{-- Panel Kanan: Form Login --}}
        <div class="col-md-6 p-4 p-md-5 bg-white">
            <div class="text-center mb-4">
                <div class="brand-mark">
                    Ichiban Stock <i class="bi bi-flower1" style="color: var(--jp-sakura); font-size: 1.15rem;"></i>
                </div>
                <div class="brand-sub mb-3">Inventory Admin</div>
                <h3 class="fw-bold mb-1">Login Admin</h3>
                <p class="small mb-0" style="color: var(--jp-muted);">
                    Masuk untuk mengelola stok barang Ichiban Stock.
                </p>
            </div>

            <form method="POST" action="{{ route('login.proses') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email Admin</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white" style="border-color: var(--jp-border); border-radius: 10px 0 0 10px;">
                            <i class="bi bi-envelope" style="color: var(--jp-muted);"></i>
                        </span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               class="form-control" style="border-radius: 0 10px 10px 0;"
                               placeholder="admin@ichiban.test" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white" style="border-color: var(--jp-border); border-radius: 10px 0 0 10px;">
                            <i class="bi bi-lock" style="color: var(--jp-muted);"></i>
                        </span>
                        <input id="password" type="password" name="password"
                               class="form-control" style="border-radius: 0 10px 10px 0;"
                               placeholder="Masukkan password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-jp w-100 py-2">
                    Masuk <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </form>

            <div class="text-center small mt-4 pt-3 border-top" style="border-color: var(--jp-border) !important; color: var(--jp-muted);">
                <i class="bi bi-shield-lock me-1"></i> Hanya untuk Admin
            </div>
        </div>
    </div>
</div>
@endsection