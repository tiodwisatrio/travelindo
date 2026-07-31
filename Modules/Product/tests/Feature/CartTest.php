<?php

use Modules\Product\Models\Product;
use Modules\SiteSetting\Models\SiteSetting;

test('halaman cart tampil kosong ketika belum ada item', function () {
    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSee('Your shopping cart is empty.');
});

test('produk bisa ditambahkan ke keranjang lalu tampil di halaman cart', function () {
    $product = Product::factory()->create(['nama_product' => 'Serum Vitamin C', 'harga_product' => 150000]);

    $this->post(route('cart.add', $product))
        ->assertRedirect();

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSee('Serum Vitamin C')
        ->assertSee('150.000', false);
});

test('menambahkan produk yang sama dua kali mengakumulasi jumlahnya', function () {
    $product = Product::factory()->create(['harga_product' => 100000]);

    $this->post(route('cart.add', $product));
    $this->post(route('cart.add', $product));

    $this->get(route('cart.index'))->assertSee('value="2"', false);
});

test('quantity cart bisa diupdate', function () {
    $product = Product::factory()->create();

    $this->post(route('cart.add', $product));
    $this->patch(route('cart.update', $product), ['quantity' => 5]);

    $this->get(route('cart.index'))->assertSee('value="5"', false);
});

test('quantity 0 atau kurang menghapus item dari cart', function () {
    $product = Product::factory()->create(['nama_product' => 'Produk Dihapus']);

    $this->post(route('cart.add', $product));
    $this->patch(route('cart.update', $product), ['quantity' => 0]);

    $this->get(route('cart.index'))
        ->assertDontSee('Produk Dihapus')
        ->assertSee('Your shopping cart is empty.');
});

test('produk bisa dihapus dari keranjang', function () {
    $product = Product::factory()->create(['nama_product' => 'Produk Hapus Manual']);

    $this->post(route('cart.add', $product));
    $this->delete(route('cart.remove', $product));

    $this->get(route('cart.index'))->assertDontSee('Produk Hapus Manual');
});

test('checkout redirect ke whatsapp ketika nomor sudah diatur', function () {
    SiteSetting::current()->update(['no_whatsapp' => '628123456789']);

    $product = Product::factory()->create(['nama_product' => 'Serum']);
    $this->post(route('cart.add', $product));

    $this->get(route('cart.checkout'))
        ->assertRedirect()
        ->assertHeaderContains('Location', 'https://wa.me/628123456789');
});

test('checkout dengan keranjang kosong kembali ke halaman cart dengan pesan error', function () {
    $this->get(route('cart.checkout'))
        ->assertRedirect(route('cart.index'));
});

test('navbar menampilkan badge jumlah item di keranjang', function () {
    $product = Product::factory()->create();
    $this->post(route('cart.add', $product));

    $this->get('/')->assertOk()->assertSee('1');
});

test('add to cart via fetch (json) mengembalikan pesan dan jumlah cart tanpa redirect', function () {
    $product = Product::factory()->create(['nama_product' => 'Toner Hidrating']);

    $this->postJson(route('cart.add', $product))
        ->assertOk()
        ->assertJson([
            'message' => 'Toner Hidrating added to cart.',
            'cartCount' => 1,
        ]);
});
