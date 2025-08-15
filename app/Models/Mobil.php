<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    use HasFactory;
     
    protected $table = 'mobil';

    protected $fillable = [
        'merek',
        'tipe',
        'warna',
        'jumlah_roda',
        'nomor_mesin',
        'gambar',
    ];

}
