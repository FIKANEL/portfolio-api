# Portfolio API

REST API backend untuk website portofolio pribadi, dibuat dengan Laravel sebagai proyek UTS mata kuliah Sistem Informasi Manajemen & Multimedia. Menyediakan endpoint untuk data *about*, project, skill, social link, dan pesan kontak.

## Model

About Info, Project, Skill, Social Link, Contact Message.

## Menjalankan

```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Data seeder berisi contoh (placeholder), bukan data pribadi sungguhan.

> Dikerjakan sebagai tugas kuliah (coursework) D4 Manajemen Informatika, Universitas Negeri Surabaya.

## Lisensi

MIT, lihat [LICENSE](LICENSE).
