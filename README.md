# Web Profil Fakultas (Template Generik + Tenant FTI)

Template website profil fakultas berbasis **PHP >= 8.3 native + HTML + CSS (Design Tokens) + JS vanilla**, tanpa hardcoding data fakultas di komponen/template.

## Struktur Utama
- `config/site.php` — Identitas, tema warna/tipografi, menu, kontak, CTA, dan urutan section Beranda (`home_sections`).
- `content/` — Koleksi konten JSON (`pages/`, `programs/`, `organization/`, `facilities/`, `staff/`, `news/`).
- `core/` — `Config`, `Content` loader, `Router`, dan `helpers.php`.
- `templates/` — `layout.php`, `header.php`, `footer.php`, `sections/`, `partials/`, dan `pages/`.
- `public/` — Front controller (`index.php`), `.htaccess`, dan aset statis (`assets/css`, `assets/js`, `assets/img`).

## Menjalankan Secara Lokal
Pastikan PHP >= 8.3 tersedia di `PATH`, lalu jalankan dari root proyek:

```powershell
php -S localhost:8000 -t public public/index.php
```

Buka `http://localhost:8000` di browser.

## Mengisi Konten Baru / Onboarding Fakultas Lain
1. Ubah identitas, warna tema, kontak, dan navigasi di `config/site.php`.
2. Ganti logo di `public/assets/img/`.
3. Isi file JSON di `content/pages/`, `content/organization/`, `content/programs/`, serta koleksi opsional `facilities/`, `staff/`, dan `news/`.
4. Aktifkan nama section di `home_sections` dan item menu di `nav` pada `config/site.php`.
