<?php

use Modules\Layanan\Models\Layanan;

test('halaman layanan menampilkan layanan aktif', function () {
    Layanan::factory()->create(['name' => 'Website Company Profile', 'status' => 1]);
    Layanan::factory()->create(['name' => 'Layanan Nonaktif', 'status' => 0]);

    $this->get(route('layanan.index'))
        ->assertOk()
        ->assertSee('Website Company Profile')
        ->assertDontSee('Layanan Nonaktif');
});

test('halaman layanan tetap tampil saat belum ada data', function () {
    $this->get(route('layanan.index'))
        ->assertOk()
        ->assertSee('Belum ada layanan yang tersedia.');
});

test('halaman detail layanan menampilkan data layanan aktif', function () {
    $layanan = Layanan::factory()->create([
        'name' => 'Facial Brightening',
        'description' => '<p>Deskripsi lengkap.</p><ul><li>Poin satu</li></ul>',
        'status' => 1,
    ]);

    $this->get(route('layanan.show', $layanan))
        ->assertOk()
        ->assertSee('Facial Brightening')
        ->assertSee('Poin satu');
});

test('halaman detail layanan nonaktif mengembalikan 404', function () {
    $layanan = Layanan::factory()->create(['status' => 0]);

    $this->get(route('layanan.show', $layanan))->assertNotFound();
});
