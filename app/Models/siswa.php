<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class siswa extends Model
{
  protected $table ='siswa';

  protected $fillable = [
    'nis',
    'nama',
    'umur',
    'alamat',
    'jenis_kelamin',
    'tempat_lahir',
    'tanggal_lahir',
    'no_telp',
  ];
}
