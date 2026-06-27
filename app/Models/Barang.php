<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'id_kategori',
        'satuan',
        'harga',
        'stok_minimal'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    public function stok()
    {
        return $this->hasOne(Stok::class, 'id_barang');
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_barang');
    }
}