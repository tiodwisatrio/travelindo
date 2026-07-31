<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Product\Database\Factories\ProductFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_product',
        'deskripsi_product',
        'harga_product',
        'image_product',
        'tipe_product',
        'urutan',
        'status',
    ];

    protected $casts = [
        'harga_product' => 'integer',
        'urutan' => 'integer',
        'status' => 'integer',
    ];

    protected static function newFactory(): ProductFactory
    {
        return ProductFactory::new();
    }
}
