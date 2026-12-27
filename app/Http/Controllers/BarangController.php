<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function dashboard()
    {
        $totalJenis = Barang::count();
        $totalStok = Barang::sum('stok');
        $totalNilai = Barang::selectRaw('COALESCE(SUM(harga_jual * stok), 0) as total')->value('total');
        $stokMenipis = Barang::where('stok', '<=', 10)->orderBy('stok')->get();
        $perKategori = Barang::selectRaw('kategori, COUNT(*) as jenis, SUM(stok) as stok')
            ->groupBy('kategori')
            ->get();

        return view('dashboard', compact('totalJenis', 'totalStok', 'totalNilai', 'stokMenipis', 'perKategori'));
    }

    public function index()
    {
        $barang = Barang::all();
        return view('barang.index', compact('barang'));
    }

    public function store(Request $request)
    {
        Barang::create($this->validasi($request));
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = Barang::all();
        $barangDetail = Barang::findOrFail($id);
        return view('barang.index', compact('barang', 'barangDetail'));
    }

    public function update(Request $request, $id)
    {
        $barangDetail = Barang::findOrFail($id);
        $barangDetail->update($this->validasi($request, $barangDetail->id));
        return redirect()->route('barang.index')->with('success', 'Barang berhasil diubah.');
    }

    public function delete($id)
    {
        Barang::findOrFail($id)->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    private function validasi(Request $request, $id = null): array
    {
        return $request->validate([
            'kode_barang' => ['required', 'string', 'max:20', Rule::unique('barang')->ignore($id)],
            'kategori' => ['required', Rule::in(Barang::KATEGORI)],
            'nama_barang' => ['required', 'string', 'max:100'],
            'harga_jual' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'unique' => 'Kode barang sudah dipakai.',
            'integer' => 'Kolom :attribute harus berupa angka bulat.',
            'min' => 'Kolom :attribute tidak boleh negatif.',
            'max' => 'Kolom :attribute maksimal :max karakter.',
            'in' => 'Kategori tidak valid.',
        ]);
    }
}