<?php

namespace Modules\Destination\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Destination extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nama_destinasi',
        'deskripsi_destinasi',
        'daerah_destinasi',
        'harga_destinasi',
        'gambar_destinasi',
        'rating_destinasi',
        'urutan',
        'status',
    ];

    protected $casts = [
        'harga_destinasi' => 'integer',
        'urutan' => 'integer',
        'status' => 'integer',
    ];
}
