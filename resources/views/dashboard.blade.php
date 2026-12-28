
@extends('layout')
@section('judul', 'Dashboard — Ichiban Stock')

@section('isi')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Dashboard</h3>
        <p class="small mb-0" style="color: var(--jp-muted);">
            Selamat datang kembali, pantau ringkasan stok Ichiban Stock hari ini.
        </p>
    </div>
    <a href="{{ route('barang.index') }}" class="btn btn-jp px-3 py-2">
        <i class="bi bi-plus-lg me-1"></i> Kelola Barang
    </a>
</div>

{{-- 4 Kartu Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card p-3 h-100 d-flex align-items-center gap-3">
            <div class="kpi-icon" style="background: var(--jp-sakura-soft); color: var(--jp-red);">
                <i class="bi bi-box-seam"></i>
            </div>
            <div>
                <div class="small" style="color: var(--jp-muted);">Total Barang</div>
                <div class="fs-4 fw-bold">{{ number_format($totalJenis ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card p-3 h-100 d-flex align-items-center gap-3">
            <div class="kpi-icon" style="background: #fff0e6; color: #c2410c;">
                <i class="bi bi-layers"></i>
            </div>
            <div>
                <div class="small" style="color: var(--jp-muted);">Total Stok</div>
                <div class="fs-4 fw-bold">{{ number_format($totalStok ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card p-3 h-100 d-flex align-items-center gap-3">
            <div class="kpi-icon" style="background: #e6f6ec; color: #166534;">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div>
                <div class="small" style="color: var(--jp-muted);">Nilai Stok</div>
                <div class="fs-5 fw-bold">Rp{{ number_format($totalNilai ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card p-3 h-100 d-flex align-items-center gap-3">
            <div class="kpi-icon" style="background: var(--jp-gold-soft); color: #854d0e;">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div>
                <div class="small" style="color: var(--jp-muted);">Stok Menipis</div>
                <div class="fs-4 fw-bold">{{ ($stokMenipis ?? collect())->count() }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Detail Stok Menipis & Per Kategori --}}
<div class="row g-3">
    <div class="col-lg-7">
        <div class="jp-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-bell-fill me-2" style="color: var(--jp-gold);"></i>Stok Menipis
                </h5>
                <span class="badge rounded-pill px-3 py-2 badge-tipis">Stok &le; 10</span>
            </div>

            @if (($stokMenipis ?? collect())->isEmpty())
                <div class="p-3 rounded-3 small" style="background: var(--jp-cream); color: var(--jp-muted);">
                    Semua barang memiliki stok aman (&gt; 10).
                </div>
            @else
                <div class="d-flex flex-column gap-2">
                    @foreach ($stokMenipis as $item)
                        <div class="d-flex justify-content-between align-items-center p-3 rounded-3"
                             style="background: #fff8f5; border: 1px solid #f2e2dd;">
                            <div>
                                <div class="fw-semibold">{{ $item->nama_barang }}</div>
                                <div class="small" style="color: var(--jp-muted);">{{ $item->kategori }}</div>
                            </div>
                            <span class="badge rounded-pill px-3 py-2 {{ $item->stok == 0 ? 'badge-habis' : 'badge-tipis' }}">
                                {{ $item->stok }} pcs
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="jp-card p-4 h-100">
            <h5 class="fw-bold mb-3">
                <i class="bi bi-tags-fill me-2" style="color: var(--jp-sakura);"></i>Per Kategori
            </h5>

            @if (($perKategori ?? collect())->isEmpty())
                <div class="p-3 rounded-3 small" style="background: var(--jp-cream); color: var(--jp-muted);">
                    Belum ada data barang.
                </div>
            @else
                <div class="d-flex flex-column gap-2">
                    @foreach ($perKategori as $kat)
                        <div class="d-flex justify-content-between align-items-center p-3 rounded-3"
                             style="background: #fff8f5; border: 1px solid #f2e2dd;">
                            <div>
                                <div class="fw-medium">{{ $kat->kategori }}</div>
                                <div class="small" style="color: var(--jp-muted);">Total stok: {{ $kat->stok }} pcs</div>
                            </div>
                            <span class="badge rounded-pill px-3 py-2 badge-kategori">
                                {{ $kat->jenis }} jenis
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection