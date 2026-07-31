<?php

namespace Modules\Header\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Header extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'key_header',
        'tagline_header',
        'judul_header',
        'deskripsi_header',
    ];
}
