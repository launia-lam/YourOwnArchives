# CharWeb — Codex Arcanum (Laravel 11/12, tanpa starter kit)

Paket ini berisi autentikasi (daftar / masuk / keluar), CRUD entri, dan profil kreator.
Tidak memerlukan Breeze atau Tailwind: gayanya memakai CSS biasa (`public/css/codex.css`),
jadi `npm run build` tidak diperlukan.

## Pasang di proyek Laravel Herd

Proyek dibuat dengan opsi **No starter kit**. Lalu:

1. Atur database MySQL di `.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=charweb`, dst.) dan buat database-nya.
2. Salin seluruh isi folder paket ini ke folder proyek. Timpa file yang sudah ada
   (`app/Models/User.php`, `routes/web.php`).
3. Jalankan:
   ```bash
   php artisan migrate
   php artisan storage:link
   ```
4. Buka `http://namaproyek.test`, daftar akun, lalu coba tambah entri.
5. Uji dengan `php artisan test`. Hapus dulu `tests/Feature/ExampleTest.php` bawaan Laravel
   karena memanggil halaman beranda tanpa database tes.

## Isi paket

| Bagian | File |
|---|---|
| Migrasi | `database/migrations/*_add_profile_fields_to_users_table.php`, `*_create_entries_table.php` |
| Model | `app/Models/User.php`, `app/Models/Entry.php` |
| Hak akses | `app/Policies/EntryPolicy.php` (terdeteksi otomatis oleh Laravel) |
| Controller | `AuthController`, `HomeController`, `ProfileController`, `EntryController` |
| Route | `routes/web.php` |
| Tampilan | `layouts/codex`, `home`, `auth/login`, `auth/register`, `profile/show`, `profile/edit`, `entries/show`, `entries/form`, `components/entry-card` |
| Gaya | `public/css/codex.css` |
| Tes | `tests/Feature/EntryAuthorizationTest.php`, `tests/Feature/AuthTest.php` |

## Aturan akses

- Pengunjung: bisa melihat beranda, profil, dan entri yang **terbit**; bisa daftar atau masuk.
- Pengguna login: bisa mengedit profilnya sendiri dan membuat/mengubah/menghapus **entri miliknya sendiri**.
- Mengubah atau menghapus data orang lain ditolak (403) lewat `EntryPolicy`; draf hanya terlihat oleh pemiliknya.

## Menyesuaikan warna

Semua warna ada di variabel `:root` pada `public/css/codex.css`. Ganti dengan hex dari desain Stitch.
