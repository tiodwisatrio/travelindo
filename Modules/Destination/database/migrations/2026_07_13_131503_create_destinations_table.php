<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('nama_destinasi');
            $table->text('deskripsi_destinasi')->nullable();
            $table->text('daerah_destinasi')->nullable();
            $table->integer('harga_destinasi');
            $table->string('gambar_destinasi')->nullable();
            $table->string('rating_destinasi')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
