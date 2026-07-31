<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tentang_kamis', function (Blueprint $table) {
            $table->id();
            $table->string('judul_tentang');
            $table->text('deskripsi_tentang')->nullable();
            $table->string('image_tentang')->nullable();
            $table->string('statistik_1_tentang')->nullable();
            $table->string('statistik_2_tentang')->nullable();
            $table->string('statistik_3_tentang')->nullable();
            $table->string('statistik_4_tentang')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tentang_kamis');
    }
};
