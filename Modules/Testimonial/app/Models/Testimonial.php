<?php

namespace Modules\Testimonial\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'testimonial_nama',
        'testimonial_deskripsi',
        'testimonial_image',
        'testimonial_jabatan',
        'urutan',
        'status',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'status' => 'integer',
    ];
}
