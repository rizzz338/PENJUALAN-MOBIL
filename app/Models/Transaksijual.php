<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksijual extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'pelanggan_id',
        'mobil_id',
        'tanggal_jual',
        'jumlah_beli',
        'total_harga'
    ];

    public function user() 
    { 
        return $this->belongsTo(Users1::class, 'user_id'); 
    }
    public function pelanggan()
    { 
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id'); 
    }
    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'mobil_id'); 
    }
}
