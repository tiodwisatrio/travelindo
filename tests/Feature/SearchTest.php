<?php

use Modules\Layanan\Models\Layanan;

test('halaman search tampil tanpa kata kunci', function () {
    $this->get(route('search'))
        ->assertOk()
        ->assertSee('Type a keyword to search for services.');
});

test('search menampilkan layanan aktif yang cocok dengan kata kunci', function () {
    Layanan::factory()->create(['name' => 'Facial Brightening', 'status' => 1]);
    Layanan::factory()->create(['name' => 'Laser Treatment', 'status' => 1]);
    Layanan::factory()->create(['name' => 'Facial Nonaktif', 'status' => 0]);

    $this->get(route('search', ['q' => 'facial']))
        ->assertOk()
        ->assertSee('Facial Brightening')
        ->assertDontSee('Laser Treatment')
        ->assertDontSee('Facial Nonaktif');
});

test('search tidak menemukan hasil menampilkan pesan kosong', function () {
    Layanan::factory()->create(['name' => 'Facial Brightening', 'status' => 1]);

    $this->get(route('search', ['q' => 'tidak-ada-ini']))
        ->assertOk()
        ->assertSee('No services match your search.');
});
