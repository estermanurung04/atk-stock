<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanPembelian extends Model
{
    protected $table = 'permintaan_pembelian';
    
    protected $fillable = [
        'nomor_po', 'tanggal_permintaan', 'daftar_barang', 
        'status', 'dibuat_oleh', 'disetujui_oleh', 
        'tanggal_disetujui', 'keterangan_penolakan'
    ];
    
    protected $casts = [
        'daftar_barang' => 'array',
        'tanggal_permintaan' => 'date',
    ];
    
    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
    
    public function penyetuju()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }
}