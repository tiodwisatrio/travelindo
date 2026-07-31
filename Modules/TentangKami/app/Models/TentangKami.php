<?php

namespace Modules\TentangKami\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TentangKami extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'judul_tentang',
        'deskripsi_tentang',
        'image_tentang',
        'statistik_1_tentang',
        'statistik_2_tentang',
        'statistik_3_tentang',
        'statistik_4_tentang',
    ];
}
