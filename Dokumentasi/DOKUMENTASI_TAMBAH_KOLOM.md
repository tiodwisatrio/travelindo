# Dokumentasi: Tambah Kolom `tagline_hero` & `image_hero` di Modul Hero

Catatan perubahan saat menambahkan dua kolom baru ke modul `Hero`: `tagline_hero` (teks pendek,
opsional) dan `image_hero` (gambar, opsional). Modul `Hero` sebelumnya cuma punya `judul_hero`,
`deskripsi_hero`, `button_hero` — belum ada field gambar sama sekali, jadi modul ini juga baru
pertama kali dapat `Service` untuk menangani upload file (pola yang sudah dipakai di modul
`Banner`/`Post`).

---

## 1. Migration

File baru (bukan edit migration lama, karena tabel `heroes` sudah pernah di-migrate):
`Modules/Hero/database/migrations/2026_07_05_000000_add_tagline_hero_and_image_hero_to_heroes_table.php`

```php
Schema::table('heroes', function (Blueprint $table) {
    $table->string('tagline_hero')->nullable()->after('judul_hero');
    $table->string('image_hero')->nullable()->after('button_hero');
});
```

`down()` men-drop kedua kolom. Sudah dijalankan via `php artisan migrate` di database dev
(tervalidasi lewat `database-schema` — kolom `tagline_hero` & `image_hero` sudah ada di tabel
`heroes`).

---

## 2. Model

File: `Modules/Hero/app/Models/Hero.php`

Tambah `tagline_hero` dan `image_hero` ke `$fillable`:

```php
protected $fillable = [
    'judul_hero',
    'tagline_hero',
    'deskripsi_hero',
    'button_hero',
    'image_hero',
];
```

---

## 3. Form Requests

File: `StoreHeroRequest.php` & `UpdateHeroRequest.php` (`Modules/Hero/app/Http/Requests/`)

Kedua field bersifat opsional — mengikuti pola `gambar_banner` di modul Banner:

```php
'tagline_hero' => ['nullable', 'string', 'max:255'],
'image_hero'   => ['nullable', 'image', 'max:2048'],
```

`authorize()` tetap cek permission asli (`hero.create` / `hero.edit`), tidak diubah.

---

## 4. Service (baru)

File baru: `Modules/Hero/app/Services/HeroService.php` — meniru pola `BannerService`, karena
modul Hero sebelumnya cuma CRUD sederhana lewat Model langsung di Controller. Begitu ada field
upload gambar, business logic-nya (simpan file, hapus file lama saat update, hapus file saat
destroy) dipindah ke Service supaya Controller tetap tipis:

```php
class HeroService
{
    public function store(array $data, array $files = []): Hero { ... }
    public function update(Hero $hero, array $data, array $files = []): void { ... }
    public function destroy(Hero $hero): void { ... }
    private function handleUploads(array $data, array $files): array { ... }
}
```

- Gambar disimpan di `storage/public/heroes/`.
- Saat update dengan file baru, gambar lama otomatis dihapus dari disk.
- Saat destroy, gambar ikut dihapus dari disk sebelum record di-soft-delete.

---

## 5. Controller

File: `Modules/Hero/app/Http/Controllers/Admin/HeroController.php`

- Inject `HeroService` lewat constructor promotion.
- `store()` dan `update()` sekarang lewat `$this->service->store()` / `->update()`, memisahkan
  data teks (`$request->safe()->except(['image_hero'])`) dari file (`$request->file('image_hero')`).
- `destroy()` lewat `$this->service->destroy($hero)` supaya file gambar ikut terhapus.

---

## 6. Views

- **create.blade.php** — tambah input `tagline_hero` (`<x-admin.input-text>`) dan
  `image_hero` (`<x-admin.file-upload>`, preview aktif).
- **edit.blade.php** — sama seperti create, plus preview gambar lama:
  ```blade
  @if ($hero->image_hero)
      <img src="{{ Storage::url($hero->image_hero) }}" class="h-24 w-auto rounded-lg object-cover border border-border">
  @endif
  ```
- **index.blade.php** — tambah kolom tabel **Tagline Hero** (teks, `—` kalau kosong) dan
  **Image Hero** (thumbnail 40×40 atau `—` kalau kosong). `colspan` empty-state disesuaikan
  dari `5` jadi `6`.

---

## 7. Tests

File: `Modules/Hero/tests/Feature/HeroTest.php`

Tambah test baru `hero baru bisa dibuat dengan tagline dan image` — pakai `Storage::fake('public')`
dan `UploadedFile::fake()->image('hero.jpg')`, assert `tagline_hero` tersimpan dan file gambar
benar-benar ada di disk (`Storage::disk('public')->assertExists(...)`). Test lama (create/update/
delete tanpa tagline & image) tetap jalan karena kedua field nullable.

Hasil: `php artisan test --compact --filter=HeroTest` → 6 test lulus, `vendor/bin/pint --dirty` bersih.

---

## Catatan Penting

- Kedua kolom **nullable/opsional** — data Hero lama (tanpa tagline/gambar) tetap valid, tidak
  perlu backfill.
- Modul Hero sekarang punya `Services/HeroService.php` — kalau nanti nambah field lain yang perlu
  logic (upload, kalkulasi, dll), taruh di sini, bukan balik ke Controller/Model langsung.
- `resources/views/welcome.blade.php` (frontend, render `$hero` dari `routes/web.php`) **belum**
  diubah untuk menampilkan `tagline_hero`/`image_hero` — file itu sedang jadi WIP user sendiri
  (ada placeholder `test king` di judul). Perlu disambungkan manual kalau mau dipakai di frontend.
