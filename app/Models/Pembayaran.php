<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;
    protected $fillable = [
        'transaksijual_id',
        'tanggal_bayar',
        'jumlah_bayar',
        'metode_bayar'
    ];
    public function transaksijual()
    {
        return $this->belongsTo(Transaksijual::class, 'transaksijual_id');
    }
}
