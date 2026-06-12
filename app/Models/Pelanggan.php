<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggans';
    use HasFactory;
    protected $fillable = [
        'nama_pelanggan', 
        'alamat', 
        'no_telp'
    ];
}
