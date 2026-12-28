<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = ['kode_barang', 'kategori', 'nama_barang', 'harga_jual', 'stok'];

    public const KATEGORI = [
        'Mie & Ramen',
        'Bahan Sushi & Bento',
        'Bumbu & Saus',
        'Minuman',
        'Snack',
    ];
}