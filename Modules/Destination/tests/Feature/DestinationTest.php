<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Destination\Models\Destination;
use Spatie\Permission\Models\Permission;

function destinationManager(): User
{
    $user = User::factory()->create();
    $user->givePermissionTo([
        Permission::firstOrCreate(['name' => 'destination.view', 'guard_name' => 'web']),
        Permission::firstOrCreate(['name' => 'destination.create', 'guard_name' => 'web']),
        Permission::firstOrCreate(['name' => 'destination.edit', 'guard_name' => 'web']),
        Permission::firstOrCreate(['name' => 'destination.delete', 'guard_name' => 'web']),
    ]);

    return $user;
}

test('user tanpa permission tidak bisa akses halaman destination', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.destinations.index'))
        ->assertForbidden();
});

test('destination baru bisa dibuat dengan gambar', function () {
    Storage::fake('public');

    $this->actingAs(destinationManager())
        ->post(route('admin.destinations.store'), [
            'nama_destinasi' => 'Gili Trawangan',
            'deskripsi_destinasi' => 'Pulau dengan pasir putih dan air jernih.',
            'daerah_destinasi' => 'Lombok, NTB',
            'harga_destinasi' => 2500000,
            'gambar_destinasi' => UploadedFile::fake()->image('gili.jpg'),
            'status' => '1',
        ])
        ->assertRedirect(route('admin.destinations.index'));

    $destination = Destination::where('nama_destinasi', 'Gili Trawangan')->first();

    expect($destination)->not->toBeNull();
    Storage::disk('public')->assertExists($destination->gambar_destinasi);
});

test('destination baru bisa dibuat tanpa gambar', function () {
    $this->actingAs(destinationManager())
        ->post(route('admin.destinations.store'), [
            'nama_destinasi' => 'Kintamani',
            'deskripsi_destinasi' => 'Kawasan dataran tinggi di Bali.',
            'daerah_destinasi' => 'Bangli, Bali',
            'harga_destinasi' => 1800000,
            'status' => '1',
        ])
        ->assertRedirect(route('admin.destinations.index'));

    $destination = Destination::where('nama_destinasi', 'Kintamani')->first();

    expect($destination)->not->toBeNull()
        ->and($destination->gambar_destinasi)->toBeNull();
});

test('destination gagal dibuat tanpa nama', function () {
    $this->actingAs(destinationManager())
        ->post(route('admin.destinations.store'), [
            'deskripsi_destinasi' => 'Deskripsi',
            'daerah_destinasi' => 'Lombok, NTB',
            'harga_destinasi' => 1000000,
            'status' => '1',
        ])
        ->assertSessionHasErrors('nama_destinasi');
});

test('destination gagal dibuat jika gambar bukan file image', function () {
    $this->actingAs(destinationManager())
        ->post(route('admin.destinations.store'), [
            'nama_destinasi' => 'Raja Ampat',
            'deskripsi_destinasi' => 'Deskripsi',
            'daerah_destinasi' => 'Papua Barat',
            'harga_destinasi' => 7500000,
            'gambar_destinasi' => UploadedFile::fake()->create('dokumen.pdf', 100),
            'status' => '1',
        ])
        ->assertSessionHasErrors('gambar_destinasi');
});

test('gambar destination bisa diganti dan file lama terhapus', function () {
    Storage::fake('public');

    $lama = UploadedFile::fake()->image('lama.jpg')->store('destinations', 'public');

    $destination = Destination::create([
        'nama_destinasi' => 'Labuan Bajo',
        'deskripsi_destinasi' => 'Deskripsi',
        'daerah_destinasi' => 'Manggarai Barat, NTT',
        'harga_destinasi' => 4200000,
        'gambar_destinasi' => $lama,
        'status' => 1,
    ]);

    $this->actingAs(destinationManager())
        ->put(route('admin.destinations.update', $destination), [
            'nama_destinasi' => 'Labuan Bajo',
            'deskripsi_destinasi' => 'Deskripsi',
            'daerah_destinasi' => 'Manggarai Barat, NTT',
            'harga_destinasi' => 4200000,
            'gambar_destinasi' => UploadedFile::fake()->image('baru.jpg'),
            'status' => '1',
        ])
        ->assertRedirect(route('admin.destinations.index'));

    $destination->refresh();

    Storage::disk('public')->assertMissing($lama);
    Storage::disk('public')->assertExists($destination->gambar_destinasi);
});

test('destination bisa dihapus beserta gambarnya', function () {
    Storage::fake('public');

    $path = UploadedFile::fake()->image('hapus.jpg')->store('destinations', 'public');

    $destination = Destination::create([
        'nama_destinasi' => 'Borobudur',
        'deskripsi_destinasi' => 'Deskripsi',
        'daerah_destinasi' => 'Magelang, Yogyakarta',
        'harga_destinasi' => 950000,
        'gambar_destinasi' => $path,
        'status' => 1,
    ]);

    $this->actingAs(destinationManager())
        ->delete(route('admin.destinations.destroy', $destination))
        ->assertRedirect(route('admin.destinations.index'));

    expect(Destination::where('id', $destination->id)->exists())->toBeFalse();
    Storage::disk('public')->assertMissing($path);
});

test('halaman destination menampilkan link detail yang valid', function () {
    Destination::create([
        'nama_destinasi' => 'Nusa Penida',
        'deskripsi_destinasi' => 'Pulau cantik dengan tebing dramatis.',
        'daerah_destinasi' => 'Bali',
        'harga_destinasi' => 1500000,
        'gambar_destinasi' => null,
        'status' => 1,
    ]);

    $destination = Destination::firstOrFail();

    $this->get(route('destinations.index'))
        ->assertOk()
        ->assertSee(route('destinations.show', $destination), false);
});
