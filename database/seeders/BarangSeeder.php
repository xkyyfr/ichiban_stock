<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['JPN-001', 'Mie & Ramen', 'Ramen Shoyu Instan', 25000, 40],
            ['JPN-002', 'Bahan Sushi & Bento', 'Nori Sushi 10 Lembar', 32000, 8],
            ['JPN-003', 'Bumbu & Saus', 'Kikkoman Shoyu 150 ml', 28000, 25],
            ['JPN-004', 'Minuman', 'Ocha Hijau Botol', 15000, 10],
            ['JPN-005', 'Snack', 'Pocky Matcha', 18000, 5],
        ];

        foreach ($data as [$kode, $kategori, $nama, $harga, $stok]) {
            Barang::updateOrCreate(
                ['kode_barang' => $kode],
                ['kategori' => $kategori, 'nama_barang' => $nama, 'harga_jual' => $harga, 'stok' => $stok],
            );
        }
    }
}