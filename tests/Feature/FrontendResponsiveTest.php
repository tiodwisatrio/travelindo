<?php

use Modules\Layanan\Models\Layanan;

test('navbar punya menu mobile dengan hamburger toggle', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('id="nav-hamburger-btn"', false)
        ->assertSee('id="nav-mobile-panel"', false)
        ->assertSee('md:hidden', false);
});

test('menu mobile tampil full-screen dengan teks besar', function () {
    $content = $this->get('/')->assertOk()->getContent();

    expect($content)->toContain('fixed inset-0 z-40 bg-white')
        ->and($content)->toContain('text-3xl sm:text-4xl md:text-5xl');
});

test('menu mobile punya animasi tirai clip-path', function () {
    $content = $this->get('/')->assertOk()->getContent();

    expect($content)->toContain('clip-path: inset(0 0 100% 0)')
        ->and($content)->toContain('nav-menu-open')
        ->and($content)->toContain('#nav-mobile-panel.nav-menu-open');
});

test('navbar selalu berada di lapisan paling atas (z-index tertinggi)', function () {
    $content = $this->get('/')->assertOk()->getContent();

    expect($content)->toContain('id="site-navbar" class="fixed top-0 inset-x-0 z-[60]');
});

test('navbar tidak bergantung pada Alpine.js yang tidak dimuat di halaman ini', function () {
    $content = $this->get('/')->assertOk()->getContent();
    expect($content)->not->toMatch('/\sx-data=/')
        ->and($content)->not->toMatch('/\sx-show=/')
        ->and($content)->not->toMatch('/\sx-cloak(\s|>|=)/');
});

test('section layanan di homepage tidak pakai lebar/tinggi fixed piksel', function () {
    Layanan::factory()->create(['status' => 1]);

    $content = $this->get('/')->assertOk()->getContent();

    expect($content)->not->toContain('style="width: 320px; height: 320px;"')
        ->and($content)->toContain('lg:grid-cols-4');
});

test('halaman layanan tidak pakai lebar/tinggi fixed piksel', function () {
    Layanan::factory()->create(['status' => 1]);

    $content = $this->get(route('layanan.index'))->assertOk()->getContent();

    expect($content)->not->toContain('style="width: 320px; height: 320px;"')
        ->and($content)->toContain('sm:w-[calc(50%-0.75rem)]');
});
