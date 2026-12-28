@extends('layout')
@section('judul', 'Kelola Barang — Ichiban Stock')

@section('isi')
@php($edit = $barangDetail ?? null)

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Kelola Barang</h3>
        <p class="small mb-0" style="color: var(--jp-muted);">
            Tambah, ubah, dan pantau ketersediaan produk Ichiban Stock.
        </p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-jp-outline btn-sm px-3 py-2">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
    </a>
</div>

{{-- Form Tambah / Edit Barang --}}
<div class="jp-card p-4 mb-4">
    <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom" style="border-color: var(--jp-border) !important;">
        <div class="kpi-icon" style="width: 42px; height: 42px; background: var(--jp-red); color: var(--jp-white); border-radius: 12px;">
            <i class="bi {{ $edit ? 'bi-pencil-square' : 'bi-plus-lg' }}"></i>
        </div>
        <div>
            <h5 class="fw-bold mb-0">{{ $edit ? 'Edit Produk' : 'Tambah Produk' }}</h5>
            <div class="small" style="color: var(--jp-muted);">
                {{ $edit ? 'Perbarui data produk lalu klik Update Produk.' : 'Isi data produk baru di bawah ini.' }}
            </div>
        </div>
    </div>

    <form method="POST" action="{{ $edit ? route('barang.update', $edit->id) : route('barang.store') }}">
        @csrf
        @if ($edit)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-3">
                <label for="kode_barang" class="form-label fw-semibold small">Kode Barang</label>
                <input id="kode_barang" name="kode_barang" class="form-control"
                       placeholder="Contoh: JPN-006"
                       value="{{ old('kode_barang', $edit?->kode_barang) }}">
            </div>

            <div class="col-md-3">
                <label for="kategori" class="form-label fw-semibold small">Kategori</label>
                <select id="kategori" name="kategori" class="form-select">
                    @foreach (\App\Models\Barang::KATEGORI as $k)
                        <option value="{{ $k }}" @selected(old('kategori', $edit?->kategori) === $k)>{{ $k }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label for="nama_barang" class="form-label fw-semibold small">Nama Barang</label>
                <input id="nama_barang" name="nama_barang" class="form-control"
                       placeholder="Contoh: Pocky Coklat"
                       value="{{ old('nama_barang', $edit?->nama_barang) }}">
            </div>

            <div class="col-md-3">
                <label for="harga_jual" class="form-label fw-semibold small">Harga Jual (Rp)</label>
                <input id="harga_jual" type="number" name="harga_jual" class="form-control"
                       placeholder="Contoh: 18000"
                       value="{{ old('harga_jual', $edit?->harga_jual) }}">
            </div>

            <div class="col-md-3">
                <label for="stok" class="form-label fw-semibold small">Jumlah Stok</label>
                <input id="stok" type="number" name="stok" class="form-control"
                       placeholder="Contoh: 25"
                       value="{{ old('stok', $edit?->stok) }}">
            </div>

            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-jp px-4 py-2">
                    <i class="bi bi-check-circle me-1"></i>
                    {{ $edit ? 'Update Produk' : 'Simpan Produk' }}
                </button>
                @if ($edit)
                    <a href="{{ route('barang.index') }}" class="btn btn-light border px-3 py-2">Batal</a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- Tabel Daftar Barang --}}
<div class="jp-card overflow-hidden">
    <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center"
         style="border-color: var(--jp-border) !important;">
        <h6 class="fw-bold mb-0">Daftar Produk</h6>
        <span class="badge rounded-pill px-3 py-1 badge-kategori">{{ $barang->count() }} barang</span>
    </div>

    <div class="table-responsive">
        <table class="table table-jp table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Kode</th>
                    <th>Kategori</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barang as $item)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $item->kode_barang }}</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1 badge-kategori">{{ $item->kategori }}</span>
                        </td>
                        <td class="fw-medium">{{ $item->nama_barang }}</td>
                        <td class="fw-semibold" style="color: var(--jp-red);">
                            Rp{{ number_format($item->harga_jual, 0, ',', '.') }}
                        </td>
                        <td>
                            @if ($item->stok == 0)
                                <span class="badge rounded-pill px-3 py-1 badge-habis">{{ $item->stok }} pcs &bull; Habis</span>
                            @elseif ($item->stok < 10)
                                <span class="badge rounded-pill px-3 py-1 badge-tipis">{{ $item->stok }} pcs &bull; Menipis</span>
                            @else
                                <span class="badge rounded-pill px-3 py-1 badge-aman">{{ $item->stok }} pcs &bull; Tersedia</span>
                            @endif
                        </td>
                        <td class="text-end pe-4 text-nowrap">
                            <a href="{{ route('barang.edit', $item->id) }}"
                               class="btn btn-sm px-3 me-1"
                               style="background: #fff6d6; color: #854d0e; border: 1px solid #f4c430; border-radius: 8px; font-weight: 600;">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </a>
                            <form method="POST" action="{{ route('barang.delete', $item->id) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus barang ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm px-3"
                                        style="background: #fff1f2; color: #E60012; border: 1px solid #fecdd3; border-radius: 8px; font-weight: 600;">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 small" style="color: var(--jp-muted);">
                            Belum ada data barang. Silakan tambahkan lewat form di atas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection