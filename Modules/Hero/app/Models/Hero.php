<?php

namespace Modules\Hero\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hero extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'judul_hero',
        'tagline_hero',
        'deskripsi_hero',
        'button_hero',
        'image_hero',
        'stat1_hero',
        'stat2_hero',
        'stat3_hero',
    ];
}
