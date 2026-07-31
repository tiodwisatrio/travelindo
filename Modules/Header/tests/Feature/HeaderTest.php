<?php

use App\Models\User;
use Modules\Header\Models\Header;
use Spatie\Permission\Models\Permission;

function headerManager(): User
{
    $user = User::factory()->create();
    $user->givePermissionTo([
        Permission::firstOrCreate(['name' => 'header.view', 'guard_name' => 'web']),
        Permission::firstOrCreate(['name' => 'header.create', 'guard_name' => 'web']),
        Permission::firstOrCreate(['name' => 'header.edit', 'guard_name' => 'web']),
        Permission::firstOrCreate(['name' => 'header.delete', 'guard_name' => 'web']),
    ]);

    return $user;
}

test('user tanpa permission tidak bisa akses halaman header', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.headers.index'))
        ->assertForbidden();
});

test('header baru bisa dibuat', function () {
    $this->actingAs(headerManager())
        ->post(route('admin.headers.store'), [
            'key_header' => 'faq',
            'tagline_header' => 'Got Questions?',
            'judul_header' => 'Frequently Asked Questions',
            'deskripsi_header' => 'Deskripsi FAQ.',
        ])
        ->assertRedirect(route('admin.headers.index'));

    expect(Header::where('key_header', 'faq')->exists())->toBeTrue();
});

test('header gagal dibuat dengan key yang sudah dipakai', function () {
    Header::create(['key_header' => 'faq', 'judul_header' => 'Frequently Asked Questions']);

    $this->actingAs(headerManager())
        ->post(route('admin.headers.store'), [
            'key_header' => 'faq',
            'judul_header' => 'Duplikat',
        ])
        ->assertSessionHasErrors('key_header');
});

test('header bisa diupdate tapi key_header tidak ikut berubah', function () {
    $header = Header::create(['key_header' => 'faq', 'judul_header' => 'Lama']);

    $this->actingAs(headerManager())
        ->put(route('admin.headers.update', $header), [
            'key_header' => 'faq-diubah',
            'judul_header' => 'Baru',
        ])
        ->assertRedirect(route('admin.headers.index'));

    $header->refresh();
    expect($header->judul_header)->toBe('Baru')
        ->and($header->key_header)->toBe('faq');
});

test('header bisa dihapus', function () {
    $header = Header::create(['key_header' => 'faq', 'judul_header' => 'Frequently Asked Questions']);

    $this->actingAs(headerManager())
        ->delete(route('admin.headers.destroy', $header))
        ->assertRedirect(route('admin.headers.index'));

    expect(Header::where('id', $header->id)->exists())->toBeFalse();
});
