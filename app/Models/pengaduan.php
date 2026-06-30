<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'judul',
        'isi',
        'tanggal',
        'tempat',
        'instansi',
        'kategori',
        'status'
    ];
}