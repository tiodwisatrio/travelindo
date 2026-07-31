# Dokumentasi: Fix Symlink `public/storage` Salah Arah

Catatan insiden: gambar yang baru diupload di halaman **SiteSetting** (Logo Atas, Logo Bawah,
Icon, OG Image) tidak muncul di admin (icon broken image), padahal upload sukses (redirect
`success`, tidak ada error validasi).

---

## Gejala

- Upload logo/icon/OG image di `/admin/site-settings` berhasil (flash message sukses).
- Tapi `<img>` preview di form tetap menampilkan broken image icon.
- Field lain yang juga pakai gambar (Banner, Klien, Layanan, Hero) berpotensi kena masalah
  yang sama karena akar masalahnya bukan di kode modul, tapi di environment lokal.

---

## Root Cause

`public/storage` adalah **symlink**, bukan folder biasa — dibuat oleh `php artisan storage:link`
supaya file di `storage/app/public/` bisa diakses publik lewat URL `/storage/...`.

Symlink itu ternyata menunjuk ke **direktori project lain**, bukan ke storage project ini
sendiri:

```bash
$ ls -la public/storage
public/storage -> /Users/tiodwisatrio/Herd/craftboard/storage/app/public
```

Padahal seharusnya:

```bash
public/storage -> /Users/tiodwisatrio/Herd/smoothic/storage/app/public
```

Kemungkinan penyebab: project `smoothic` ini awalnya di-copy/rename dari project lama bernama
`craftboard` (masih ada di `~/Herd/craftboard`), dan symlink `public/storage` ikut ter-copy
sebagai symlink absolut — tidak otomatis ikut menyesuaikan ke path project baru.

**Akibatnya:**
- File upload baru (`Storage::disk('public')->store(...)`) tetap tersimpan **dengan benar** di
  `smoothic/storage/app/public/site-settings/` — proses upload di kode (`SiteSettingService`)
  tidak ada masalah sama sekali.
- Tapi saat browser request `/storage/site-settings/xxx.png`, web server ikut symlink yang
  salah dan membaca folder `craftboard/storage/app/public/site-settings/` — folder yang beda
  fisik, isinya file lama/berbeda. Karena file barunya tidak ada di sana → 404 → broken image.

Dua project itu kebetulan punya struktur folder storage yang mirip (`avatars`, `banners`,
`kliens`, `layanans`, `site-settings`), jadi gejalanya bukan "semua gambar hilang", tapi
"gambar lama masih nyantol dari project lain, gambar baru tidak pernah update".

---

## Fix

Hapus symlink yang salah, lalu generate ulang dengan `artisan storage:link` supaya menunjuk ke
storage project ini sendiri:

```bash
rm public/storage
php artisan storage:link --no-interaction
```

Hasil:

```bash
public/storage -> /Users/tiodwisatrio/Herd/smoothic/storage/app/public
```

Tidak ada file yang dihapus/hilang — operasi ini cuma mengganti arah symlink, file asli di
`storage/app/public/` tidak disentuh sama sekali.

---

## Catatan Penting

- Ini **bukan bug di kode aplikasi** — alur upload (`Service` → `Storage::disk('public')->store()`)
  dan render (`Storage::url(...)`) di semua modul (SiteSetting, Banner, Klien, Layanan, Hero,
  Post) sudah benar. Masalahnya murni symlink lokal yang nyasar ke direktori project lain.
- Kalau di masa depan project ini di-**copy/clone ke folder baru lagi** (misal untuk setup mesin
  baru atau environment lain), **wajib** cek ulang `public/storage`:
  ```bash
  ls -la public/storage
  ```
  Kalau symlink-nya menunjuk ke path project lama/salah, hapus dan `php artisan storage:link`
  ulang. Ini bukan sesuatu yang otomatis ke-fix oleh `composer install` / `git clone` biasa,
  karena symlink absolut ikut ter-copy apa adanya oleh OS.
- Tidak perlu ada perubahan kode/migration/test untuk masalah ini — murni environment fix.
