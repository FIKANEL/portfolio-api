# Portfolio API

REST API backend untuk website portofolio pribadi, dibangun dengan **Laravel 12** (PHP 8.2). API ini menyajikan data profil, proyek, skill, dan tautan sosial untuk frontend, menerima pesan dari form kontak, dan menyediakan endpoint CRUD untuk panel admin.

Proyek UTS mata kuliah **Sistem Informasi Manajemen (SIMM)**, D4 Manajemen Informatika, Universitas Negeri Surabaya.

## Fitur

- Endpoint publik read-only untuk frontend portofolio.
- Form kontak dengan validasi (`name`, `email`, `message`), tersimpan ke database dengan status `is_read`.
- CRUD lengkap untuk semua konten melalui endpoint admin.
- Urutan tampilan diatur lewat kolom `order`. Proyek bisa disembunyikan dengan `is_active = false`.
- Format respons JSON yang seragam.
- Seeder berisi data contoh siap pakai.

## Tech Stack

| Bagian | Teknologi |
|---|---|
| Framework | Laravel 12 |
| Bahasa | PHP 8.2 |
| Database | SQLite (default), bisa diganti MySQL/PostgreSQL lewat `.env` |
| ORM | Eloquent + migrations & seeders |

## Endpoint

Semua endpoint berada di bawah prefix `/api`.

### Publik

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/about` | Profil (satu record) |
| GET | `/projects` | Proyek aktif, urut berdasarkan `order` |
| GET | `/skills` | Daftar skill |
| GET | `/social-links` | Tautan sosial |
| POST | `/contact` | Kirim pesan dari form kontak |

### Admin (CRUD)

| Resource | Endpoint | Aksi |
|---|---|---|
| About | `/about-admin` | show, store, update |
| Projects | `/projects-admin` | index, show, store, update, destroy |
| Skills | `/skills-admin` | index, show, store, update, destroy |
| Social links | `/social-links-admin` | index, show, store, update, destroy |
| Pesan masuk | `/messages-admin` | index, show, update (tandai dibaca), destroy |

### Format respons

```json
{
  "success": true,
  "data": [ ... ],
  "message": "Daftar proyek berhasil diambil."
}
```

### Contoh

```bash
# Ambil daftar proyek
curl http://127.0.0.1:8000/api/projects

# Kirim pesan kontak
curl -X POST http://127.0.0.1:8000/api/contact \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"name":"Budi","email":"budi@example.com","message":"Halo!"}'
```

## Model Data

| Model | Kolom utama |
|---|---|
| `AboutInfo` | full_name, tagline, university, program_studi, description, location, focus, hero_greeting, hero_subtitle, email, profile_image |
| `Project` | title, description, image_url, project_url, gradient, emoji, tags (array), order, is_active |
| `Skill` | name, icon, level, order |
| `SocialLink` | platform, url, username, icon, order |
| `ContactMessage` | name, email, message, is_read |

## Menjalankan Secara Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # bila memakai SQLite (default)
php artisan migrate --seed
php artisan serve
```

API berjalan di `http://127.0.0.1:8000/api`.

## Catatan

- ⚠️ Endpoint admin **belum memakai autentikasi** (batasan lingkup tugas UTS). Tambahkan middleware `auth:sanctum` sebelum dipakai di lingkungan nyata. Laravel Sanctum sudah terpasang.
- Data seeder hanya contoh. Ganti dengan data asli sebelum deploy.

## Lisensi

MIT. Lihat [LICENSE](LICENSE).