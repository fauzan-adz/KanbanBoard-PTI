# Kanban PTI

Aplikasi Kanban operasional berbasis Laravel. Setiap grup kerja memiliki papan Kanban tertutup, kategori, daftar kolom, anggota dengan role, serta alur _request card_ yang harus disetujui admin/moderator.

## Anggota Kelompok

- **[Nama Anggota 1]** — `[NIM 1]`
- **[Nama Anggota 2]** — `[NIM 2]`

## Stack

- **PHP** 8.2+ (development dilakukan menggunakan PHP 8.3)
- **Laravel** 12
- **Database** MySQL/MariaDB (default) atau SQLite (testing menggunakan SQLite in-memory)
- **Frontend** Blade, Bootstrap 5, Vite, SortableJS
- **Auth** Laravel UI (login, register, logout, reset kata sandi dengan tampilan split-card)

## Requirements

```bash
php -v
composer -V
node -v
npm -v
```

## Quick Start (MySQL)

```bash
# 1. Install dependency PHP
composer install

# 2. Siapkan environment
cp .env.example .env
php artisan key:generate

# 3. Buat database (sesuaikan user/password MySQL Anda)
mysql -u root -p -e "CREATE DATABASE kanban_pti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Sesuaikan DB_USERNAME / DB_PASSWORD di .env, lalu:
php artisan migrate --seed

# 5. Build frontend
npm install
npm run build

# 6. Jalankan
php artisan serve
```

Buka <http://127.0.0.1:8000>.

### Login hasil seeder

| Role sistem                | Email                    | Username     | Password   |
| -------------------------- | ------------------------ | ------------ | ---------- |
| Superadmin                 | `superadmin@example.com` | `superadmin` | `password` |
| User (moderator grup demo) | `test@example.com`       | `testuser`   | `password` |
| User (anggota grup demo)   | `staff@example.com`      | `staff`      | `password` |

Seeder juga membuat grup **Operasional Toko Pusat** berisi kategori, kolom, card, dan satu request card yang menunggu approval.

## Quick Start (SQLite, tanpa MySQL)

```bash
composer install
cp .env.example .env
# ubah DB_CONNECTION=sqlite dan hapus/komentari DB_HOST..DB_PASSWORD
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

## Peran dan Hak Akses

**Role sistem** (`App\Enums\SystemRole`):

- `superadmin` — akses penuh ke semua grup, satu-satunya yang boleh membuat/menghapus grup.
- `user` — akses dibatasi oleh keanggotaan grup.

**Role grup** (`App\Enums\GroupRole`), disimpan di pivot `group_user`:

| Aksi                            | Admin | Moderator | Anggota (`generic_user`) |
| ------------------------------- | ----- | --------- | ------------------------ |
| Melihat board                   | ✅    | ✅        | ✅                       |
| Mengubah info grup              | ✅    | —         | —                        |
| Mengelola anggota & role        | ✅    | —         | —                        |
| Mengelola kategori & board list | ✅    | —         | —                        |
| Membuat card langsung           | ✅    | ✅        | —                        |
| Mengajukan request card         | ✅    | ✅        | ✅                       |
| Approve/reject request card     | ✅    | ✅        | —                        |
| Memindahkan card                | ✅    | ✅        | ✅                       |
| Menghapus card                  | ✅    | ✅        | —                        |

Aturan ini terpusat di `app/Policies/GroupPolicy.php` dan helper di `app/Models/User.php`.

## Alur Aplikasi

1. **Guest** diarahkan ke `/login`. Registrasi mandiri membuat user dengan role sistem `user`.
2. **Dashboard** (`/groups`) menampilkan grup yang boleh diakses. Superadmin melihat semua grup.
3. **Board** (`/groups/{group}`) memuat kolom, card approved, kategori, anggota, dan antrean request card.
4. **Request card** dibuat anggota dengan status `pending` dan `board_list_id = null`.
5. **Admin/moderator** menyetujui request → card menjadi `approved`, ditempatkan ke kolom, dan dicatat di `card_activities`; atau menolak → status `rejected`.
6. **Drag & drop** mengirim PATCH JSON ke endpoint move. Posisi card diperbarui dalam transaksi dan perpindahan antar-kolom dicatat sebagai aktivitas.

## Arsitektur

Alur satu request:

```
routes/web.php
  → FormRequest (validasi + otorisasi)
  → Controller (orkestrasi + transaksi)
  → Policy (aturan akses)
  → Model / Enum (domain)
  → Blade view atau JSON response
```

### Struktur direktori penting

```
app/
├── Enums/                 # SystemRole, GroupRole, CardStatus, CardAction
├── Http/
│   ├── Controllers/       # Auth + controller domain
│   └── Requests/          # Validasi & otorisasi per aksi
├── Models/                # User, Group, GroupUser, Category, BoardList, Card, CardActivity
├── Policies/GroupPolicy.php
└── Providers/AppServiceProvider.php  # registrasi policy

database/
├── migrations/            # skema tabel
├── seeders/               # DatabaseSeeder + DemoBoardSeeder
└── factories/UserFactory.php

resources/
├── js/app.js              # entry Vite (Bootstrap + SortableJS)
├── sass/app.scss          # entry Vite (Bootstrap SCSS)
└── views/
    ├── auth/              # login, register, reset password
    ├── groups/            # dashboard + board + partials modal
    └── layouts/app.blade.php
```

### Model data

```
User ──< group_user >── Group
                          ├──< Category
                          ├──< BoardList ──< Card (approved)
                          └──< Card ──< CardActivity
```

- `Card.status` menggunakan enum `CardStatus` (`pending`, `approved`, `rejected`).
- `CardActivity.action` menggunakan enum `CardAction`.
- Role pada pivot `group_user` di-cast ke `GroupRole` melalui model pivot `GroupUser`.
- Semua route anak memakai **scoped bindings** (`scopeBindings()`), sehingga card/list/category/member dari grup lain otomatis 404.

## Konfigurasi

Konfigurasi utama ada di `.env`:

| Variable           | Default        | Keterangan                        |
| ------------------ | -------------- | --------------------------------- |
| `APP_NAME`         | `Kanban PTI`   | Nama aplikasi di navbar & title   |
| `APP_TIMEZONE`     | `Asia/Jakarta` | Zona waktu aplikasi               |
| `APP_LOCALE`       | `id`           | Locale aplikasi                   |
| `DB_CONNECTION`    | `mysql`        | `mysql`, `mariadb`, atau `sqlite` |
| `DB_DATABASE`      | `kanban_pti`   | Nama database                     |
| `SESSION_DRIVER`   | `database`     | Sesi disimpan di tabel `sessions` |
| `CACHE_STORE`      | `database`     | Cache disimpan di tabel `cache`   |
| `QUEUE_CONNECTION` | `database`     | Queue disimpan di tabel `jobs`    |

Mail memakai `MAIL_MAILER=log`; link reset password akan muncul di `storage/logs/laravel.log`.

## Testing

```bash
php artisan test
```

Test memakai SQLite in-memory (lihat `phpunit.xml`) sehingga tidak menyentuh database lokal. Cakupan saat ini:

- autentikasi & redirect guest,
- pembuatan grup dan pembatasan role,
- undangan anggota dan proteksi admin terakhir,
- alur request → approve card,
- perpindahan card + activity log,
- scoped binding antar-grup.

## Perintah Berguna

```bash
php artisan migrate:fresh --seed   # reset database + data demo
php artisan route:list             # daftar route
php artisan optimize:clear         # bersihkan cache config/route/view
./vendor/bin/pint                  # format kode PHP
composer run dev                   # jalankan server, queue, pail, dan Vite sekaligus
npm run dev                        # Vite hot reload
npm run build                      # build asset produksi
```

## Troubleshooting

**`vendor/autoload.php` tidak ditemukan** — dependency belum di-install: jalankan `composer install`.

**Composer menolak lock file karena versi PHP** — lock dibuat untuk PHP yang lebih baru. Jalankan `composer update` pada versi PHP yang dipakai.

**`SQLSTATE[HY000] [1045] Access denied`** — kredensial MySQL di `.env` salah, atau database `kanban_pti` belum dibuat.

**Perubahan CSS/JS tidak muncul** — jalankan `npm run dev` atau `npm run build`, lalu hard-refresh browser.
