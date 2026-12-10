# PRD-Development — Template Web Profil Fakultas (Generic)

Versi : 1.1
Status : Draft (menunggu review)
Owner : Dane / GUCC
Acuan mapping : https://kedokteran.gunadarma.ac.id (FKUG) — audit langsung 11 Des 2026
               (lihat Lampiran A: Audit Tipografi & Lampiran B: Peta Situs)
Stack target : PHP (server-rendered template) + HTML + CSS + JS vanilla (opsional)
Prinsip utama : Nol konten hardcoded fakultas. Satu template, semua identitas,
tema, menu, dan isi halaman dikendalikan lewat konfigurasi + content collection.

---

## 1. Ringkasan & Tujuan

Membangun template website profil fakultas yang reusable dari hasil mapping
web FKUG. FKUG hanya menjadi contoh data (sample tenant), bukan isi template.

Masalah yang diselesaikan:
- Membuat web profil fakultas baru butuh waktu berulang karena struktur,
  navigasi, dan komponen selalu mirip.
- Konten institusi sering ditulis langsung di HTML sehingga sulit dirawat
  dan berisiko inkonsisten antar halaman.

Hasil yang diharapkan:
- Membuat web fakultas baru = copy folder template + isi `config/site.php`
  (atau JSON) + isi folder `content/` + ganti logo/warna. Tanpa mengubah kode
  komponen/template.

### Goals (MVP)
- G1. Semua teks, gambar, tautan, menu, dan struktur section berasal dari data.
- G2. Warna, tipografi, dan radius dikontrol via CSS custom properties.
- G3. Section dapat diaktifkan/dinonaktifkan dan diurutkan ulang via konfigurasi.
- G4. Halaman list + detail untuk entitas dinamis (Fasilitas, Staf, Berita).
- G5. Performa cepat (PHP native, CSS/JS tanpa build step berat, gambar lazy-load).

### Non-Goals (MVP)
- NG1. Bukan multi-tenant SaaS dengan database user/role kompleks.
- NG2. Bukan LMS, SIAKAD, e-learning, atau sistem pendaftaran internal.
- NG3. Bukan CMS admin web penuh (update konten via file; CMS bisa fase lanjut).

---

## 2. Pilihan Arsitektur Multi-Tenant (Rekomendasi + Trade-off)

Karena stack menggunakan PHP + HTML + CSS, ada dua cara menerapkan template:

| Opsi                          | Cara kerja | Kelebihan | Risiko / Trade-off |
|-------------------------------|------------|-----------|--------------------|
| **A. Copy-per-Faculty (Rekomendasi MVP)** | 1 repo template (`gucc-web-fk`). Setiap fakultas = repo/folder deploy sendiri berisi `config/` + `content/` + `assets/`. Kode `src/` + `templates/` identik. | Deploy sederhana (shared hosting Apache/Nginx + PHP 8.x cukup); isolasi penuh antar fakultas; tidak ada risiko data silang; mudah di-host di domain fakultas masing-masing. | Perbaikan bug pada komponen inti harus disinkronkan ke repo turunan (mitigasi: pisahkan folder `core/` dari folder `config/` & `content/`). |
| **B. Single Codebase Multi-Tenant** | Satu aplikasi PHP; tenant ditentukan dari subdomain/domain (`fkug.domain.ac.id` -> `content/fkug/`). | Update komponen sekali untuk semua fakultas; satu deployment. | Perlu konfigurasi web server wildcard/subdomain; butuh mitigasi cross-tenant cache & routing; overkill jika fakultas dikelola mandiri oleh masing-masing kampus. |

**Rekomendasi:** Pilih **Opsi A** untuk MVP (3–5 fakultas pertama). Susun folder
agar `core/` (logika + template) terpisah total dari `config/` dan `content/`.
Jika nanti mengelola >5 fakultas dan semua deploy bersama, migrasi ke Opsi B
hanya mengganti resolver path konten dari `content/` menjadi `content/{tenant}/`.

---

## 3. Prinsip Template (Anti-Hardcoding)

Aturan wajib untuk semua kode di template:
1. Dilarang menulis nama fakultas, kampus, gelar, tahun, akreditasi, nomor
   telepon, atau email langsung di file `.php` template maupun CSS.
2. Semua section membaca variabel dari `config/` dan collection `content/`.
3. Jika collection kosong (misal fakultas belum punya Berita), section otomatis
   disembunyikan (atau menampilkan empty state di halaman index), bukan error.
4. Setiap section di Beranda bersifat opsional dan diurutkan lewat konfigurasi
   `home_sections`.
5. Gambar memiliki fallback default (placeholder SVG) bila path kosong/tidak ada.

---

## 4. Struktur Folder Template

```
gucc-web-fk/
├── config/
│   └── site.php               # Identitas, tema, navigasi, urutan section, kontak
├── content/
│   ├── pages/                 # Konten halaman statis (tentang, pendaftaran, dsb.)
│   ├── programs/              # Data program studi
│   ├── facilities/            # Data fasilitas (json/md per item)
│   ├── staff/                 # Data staf pengajar
│   ├── organization/          # Struktur organisasi
│   └── news/                  # Data berita
├── public/
│   ├── index.php              # Front controller / router
│   ├── assets/
│   │   ├── css/
│   │   │   ├── tokens.css     # CSS variables (warna, tipografi, spacing)
│   │   │   ├── base.css       # Reset + tipografi + utilitas layout
│   │   │   └── components.css # Styling semua komponen & section
│   │   ├── js/
│   │   │   └── main.js        # Nav mobile, filter, smooth scroll (vanilla)
│   │   └── img/               # Logo & gambar default
├── core/
│   ├── Router.php             # Rute statis + dinamis (/fasilitas/{id})
│   ├── Content.php            # Loader + filter + paginasi content collection
│   ├── Config.php             # Akses konfigurasi bertipe + nilai default
│   └── helpers.php            # e() (escape HTML), asset(), url(), formatDate()
├── templates/
│   ├── layout.php             # HTML head, header, footer, meta SEO
│   ├── partials/              # Kartu, pagination, breadcrumb, empty-state
│   ├── sections/              # Satu file per section Beranda
│   └── pages/                 # home.php, facility-index.php, facility-detail.php,
│                              # staff-index.php, staff-detail.php, news-index.php,
│                              # news-detail.php, 404.php
└── PRD-Development.md
```

---

## 5. Skema Konfigurasi (`config/site.php`)

Semua nilai di bawah adalah contoh untuk FKUG; pada template dikosongkan
atau diisi placeholder generik.

```php
return [
  'identity' => [
    'name'        => 'Fakultas Kedokteran',          // contoh: '' di template
    'university'  => 'Universitas Gunadarma',
    'short_name'  => 'FKUG',
    'tagline'     => 'Pelopor Informatika ... di Indonesia',
    'description' => 'Deskripsi singkat fakultas untuk meta & footer.',
    'logo'        => '/assets/img/logo.png',
    'favicon'     => '/assets/img/favicon.png',
    'language'    => 'id',
  ],
  'theme' => [
    // Override nilai CSS custom property di tokens.css
    'primary'      => '#1b2a4a',  // --color-primary (navy)
    'primary_dark' => '#14213d',  // --color-ink
    'secondary'    => '#253b65',  // --color-secondary
    'accent'       => '#2563a9',  // --color-accent (CTA)
    'highlight'    => '#facc15',  // --color-highlight (aksen emas)
    'surface'      => '#f8fafc',  // --color-surface
    'text'         => '#14213d',  // --color-text
    'text_muted'   => '#64748b',  // --color-muted
    'border'       => '#e2e8f0',  // --color-border
    'radius'       => '12px',
    'font_family'  => "'Manrope', system-ui, sans-serif",  // hasil audit FKUG: satu keluarga font
  ],
  'contact' => [
    'address' => 'Kampus F8 ..., Jl. ...',
    'phone'   => '(021) 0000000',
    'email'   => 'fakultas@kampus.ac.id',
    'map_url' => '', // opsional: link Google Maps
  ],
  'cta' => [
    'primary_label' => 'Daftar Sekarang',
    'primary_url'   => 'https://admission.example.ac.id', // eksternal / halaman internal
    'visit_label'   => 'Hubungi Admin',
    'visit_url'     => 'mailto:fakultas@kampus.ac.id',
  ],
  'nav' => [
    // anchor (#about) untuk Beranda; URL penuh untuk halaman index
    ['label' => 'Beranda',       'href' => '/#home',      'enabled' => true],
    ['label' => 'Tentang Kami',  'href' => '/#about',     'enabled' => true],
    ['label' => 'Program Studi', 'href' => '/#program',   'enabled' => true],
    ['label' => 'Fasilitas',     'href' => '/fasilitas',  'enabled' => true],
    ['label' => 'Pendaftaran',   'href' => '/#register',  'enabled' => true],
    ['label' => 'Berita',        'href' => '/berita',     'enabled' => true],
  ],
  // Urutan & visibilitas section Beranda
  'home_sections' => [
    'hero', 'stats', 'about', 'organization', 'programs',
    'features', 'facilities', 'staff', 'admissions', 'news', 'cta_banner',
  ],
  'stats' => [
    ['value' => 'Unggul', 'label' => 'Akreditasi LAM ...'],
    ['value' => '2018',   'label' => 'Tahun Berdiri'],
  ],
];
```

---

## 6. Skema Content Collection (Data Model)

Format file: JSON (paling sederhana untuk PHP native: `json_decode`), atau
Markdown + front-matter bila ingin body artikel berupa teks panjang.
Untuk MVP tanpa library tambahan, gunakan **satu file JSON per item** di folder
koleksinya (misal `content/news/67.json`) atau satu `index.json` per koleksi
untuk data kecil. Loader membaca semua file lalu memvalidasi field wajib.

### 6.1 Collection `programs/`
| Field        | Tipe   | Wajib | Keterangan |
|--------------|--------|-------|------------|
| `id`         | string | Ya    | Slug unik, mis. `s1-kedokteran` |
| `title`      | string | Ya    | Nama program, mis. `Kedokteran (S1)` |
| `degree`     | string | Ya    | Gelar lulusan, mis. `S.Ked` |
| `summary`    | string | Ya    | Deskripsi 1–2 kalimat (tampil di kartu) |
| `description`| string | Tidak | Deskripsi lengkap |
| `order`      | int    | Ya    | Urutan tampil |

### 6.2 Collection `organization/`
| Field        | Tipe   | Wajib | Keterangan |
|--------------|--------|-------|------------|
| `id`         | string | Ya    | Slug unik |
| `role`       | string | Ya    | Jabatan, mis. `Dekan`, `Wakil Dekan ...` |
| `name`       | string | Ya    | Nama + gelar |
| `photo`      | string | Tidak | Path foto; fallback placeholder avatar |
| `tier`       | int    | Ya    | `1` = pimpinan utama (kartu besar), `2` = wakil/bidang |

### 6.3 Collection `facilities/`
| Field        | Tipe     | Wajib | Keterangan |
|--------------|----------|-------|------------|
| `id`         | string   | Ya    | ID/slug, mis. `31` atau `anatomage` |
| `title`      | string   | Ya    | Nama fasilitas |
| `category`   | string   | Tidak | Kategori untuk filter, mis. `Laboratorium` |
| `summary`    | string   | Ya    | Ringkasan kartu |
| `body`       | string   | Ya    | Deskripsi lengkap (HTML ter-sanitasi / Markdown) |
| `highlights` | string[] | Tidak | Poin "Sarana & Prasarana" |
| `image`      | string   | Tidak | Gambar utama |
| `featured`   | bool     | Ya    | Masuk pratinjau 6 kartu di Beranda |

### 6.4 Collection `staff/`
| Field        | Tipe     | Wajib | Keterangan |
|--------------|----------|-------|------------|
| `id`         | string   | Ya    | ID/slug |
| `name`       | string   | Ya    | Nama beserta gelar |
| `role_label` | string   | Ya    | Label peran, mis. `STAFF PENGAJAR` |
| `category`   | string   | Tidak | Kategori filter, mis. `Ilmu Klinis` |
| `expertise`  | string[] | Ya    | Daftar bidang keahlian |
| `summary`    | string   | Ya    | Ringkasan keahlian di kartu |
| `bio`        | string   | Tidak | Riwayat singkat |
| `photo`      | string   | Tidak | Foto profil |
| `featured`   | bool     | Ya    | Tampil di Beranda |

### 6.5 Collection `news/`
| Field        | Tipe   | Wajib | Keterangan |
|--------------|--------|-------|------------|
| `id`         | string | Ya    | ID/slug |
| `title`      | string | Ya    | Judul berita |
| `date`       | string | Ya    | ISO `YYYY-MM-DD` (untuk sorting desc) |
| `category`   | string | Tidak | Mis. `Pengabdian kepada masyarakat` |
| `excerpt`    | string | Ya    | Cuplikan 1–2 kalimat |
| `body`       | string | Ya    | Isi artikel lengkap |
| `image`      | string | Tidak | Thumbnail / gambar utama |
| `featured`   | bool   | Ya    | Tampil di 3 kartu Beranda |

### 6.6 Dokumen Tunggal (`content/pages/`)
- `about.json`: `{ "vision": "...", "missions": ["..."], "goals": ["..."] }`
- `features.json`: `[{ "icon": "...", "title": "...", "description": "..." }]`
- `admissions.json`: `[{ "step": "01", "title": "...", "description": "..." }]`

---

## 7. Peta Situs & Routing (PHP Router)

Front controller di `public/index.php` menerima URI, mencocokkan pola rute:

| Rute                  | Template                       | Data yang dibutuhkan |
|-----------------------|--------------------------------|----------------------|
| `/`                   | `pages/home.php`               | `site.php` + koleksi yang `featured` |
| `/#home` .. `/#news`  | Anchor section di `home.php`   | Sesuai `home_sections` |
| `/fasilitas`          | `pages/facility-index.php`     | Semua `facilities` + filter kategori |
| `/fasilitas/{id}`     | `pages/facility-detail.php`    | 1 item `facilities` (404 bila tidak ada) |
| `/staff`              | `pages/staff-index.php`        | Semua `staff` + filter kategori |
| `/staff/{id}`         | `pages/staff-detail.php`       | 1 item `staff` (404 bila tidak ada) |
| `/berita`             | `pages/news-index.php`         | Semua `news` (urut `date` desc, paginasi) |
| `/berita/{id}`        | `pages/news-detail.php`        | 1 item `news` (404 bila tidak ada) |

Query string yang didukung:
- `/fasilitas?kategori=Laboratorium`
- `/staff?kategori=Ilmu+Klinis`
- `/berita?page=2`

---

## 8. Style Guide & Design System

Mengacu palet FKUG sebagai default, disimpan sebagai token sehingga fakultas lain
cukup mengganti nilai di `config/site.php` tanpa menyentuh CSS komponen.

### 8.1 Palet Warna Default

| Token CSS          | Hex default | Penggunaan |
|--------------------|-------------|------------|
| `--color-primary`  | `#1b2a4a`  | Navbar, footer, latar hero gelap, heading besar |
| `--color-ink`      | `#14213d`  | Teks body & judul kartu |
| `--color-secondary`| `#253b65`  | Sub-section, hover gelap, border aksen |
| `--color-accent`   | `#2563a9`  | Tombol CTA primer, tautan aktif, ikon |
| `--color-highlight`| `#facc15`  | Aksen emas: nomor langkah, angka statistik, badge |
| `--color-surface`  | `#f8fafc`  | Latar section selang-seling |
| `--color-surface-2`| `#eef2f7`  | Hover kartu, latar chip filter |
| `--color-muted`    | `#64748b`  | Deskripsi sekunder, meta tanggal, placeholder |
| `--color-border`   | `#e2e8f0`  | Garis tepi kartu, divider |
| `--color-white`    | `#ffffff`   | Latar kartu dasar & teks di atas latar gelap |

Aturan kontras (WCAG 2.1 AA):
- Teks paragraf wajib `--color-ink` (≥12:1 di putih).
- `--color-muted` hanya untuk teks sekunder/meta (kontras ≈4.5:1).
- Tombol primer: teks putih di atas `--color-accent` (≥4.5:1).

### 8.2 Tipografi & Skala Spacing

> **Koreksi dari audit langsung (v1.1):** draf v1.0 mengasumsikan `'Plus Jakarta
> Sans'`. Hasil audit situs live membuktikan FKUG **hanya merender Manrope**
> (Google Fonts, weight 400/600/700/800). Detail lengkap ada di **Lampiran A**.
> Token default template: `--font-sans: 'Manrope', system-ui, -apple-system,
> BlinkMacSystemFont, 'Segoe UI', sans-serif`.

- Font tunggal: `Manrope` (variable, weight 400–800), fallback `system-ui`.
- Aturan letter-spacing bersifat **em-based**, bukan px (ikut menyesuaikan
  ukuran responsif):
  - `h1–h6`, `.brand b`: `-0.035em`
  - `p, a, span, small, label, td, th`: `-0.008em`
  - Eyebrow / tag / badge uppercase: `+0.06em` (mis. 11px → 0.66px)
- H1 Hero: `52px` weight `800`, line-height `1.15`, letter-spacing `-1.82px`;
  mobile `34px` (≤600px) / `40px` (≤900px).
- H2 Subjudul hero: `25px` weight `600`, line-height `1.3`; mobile `20px`.
- H2 Judul Section: `36px` weight `700`, line-height `1.2`, `--color-primary`;
  mobile `29px`.
- H3 Judul Kartu: `20px` weight `700`, line-height `1.35` (kartu program/berita).
- Eyebrow (label kecil di atas H2): `11px`, uppercase, letter-spacing `0.06em`,
  weight `700`.
- Body: `16px` weight `400`, line-height `1.65` (paragraf utama `1.75` di blok
  visi/misi); meta/secondary: `13px–14px`.
- **Catatan untuk template:** FKUG memakai `px` mati per breakpoint (bukan
  `clamp()`), sehingga skalanya "melompat". Template baru sebaiknya memakai
  `clamp()` sesuai rentang di Lampiran A.4.
- Spacing memakai kelipatan 8px: `--space-1: 8px`, `--space-2: 16px`,
  `--space-3: 24px`, `--space-4: 32px`, `--space-6: 48px`, `--space-8: 64px`.
- Padding section vertikal: `64px` desktop, `40px` mobile.
- Container maksimum: `1200px`, padding horizontal `24px` (mobile `16px`).

### 8.3 Komponen Dasar & State

- **Button Primer**: bg `--color-accent`, teks putih, padding `12px 24px`,
  radius `var(--radius)`, hover: gelapkan 8% + translateY(-1px); focus-visible:
  outline `3px` aksen emas/biru; disabled: opacity 0.5, cursor not-allowed.
- **Button Sekunder (ghost di hero gelap)**: border `1px rgba(255,255,255,0.4)`,
  teks putih, hover: bg `rgba(255,255,255,0.08)`.
- **Card**: bg putih, border `1px solid var(--color-border)`, radius `12px`,
  padding `24px`, hover: shadow halus + border berubah ke aksen.
- **Chip Filter**: pill (`border-radius: 999px`), bg surface-2; state aktif:
  bg `--color-primary`, teks putih; keyboard accessible (`aria-pressed`).
- **Empty State**: ikon sederhana + judul + deskripsi singkat + tombol kembali;
  dipakai pada halaman index bila hasil filter/koleksi kosong.
- **Skeleton**: blok abu-abu berdenyut (CSS animation, mati bila
  `prefers-reduced-motion: reduce`) — hanya dipakai jika nanti ada fetch JS.

### 8.4 Breakpoint Responsif

| Breakpoint | Lebar       | Perilaku umum |
|------------|-------------|---------------|
| Mobile     | `< 768px`   | Menu hamburger (drawer), grid 1 kolom, statistik 2 kolom |
| Tablet     | `768–1023px`| Grid 2 kolom, menu horizontal tetap jika muat |
| Desktop    | `>= 1024px` | Grid 3–4 kolom, menu lengkap, efek hover aktif |

---

## 9. Spesifikasi Section Beranda (Design & Perilaku)

Setiap section adalah partial terpisah di `templates/sections/`. Jika datanya
kosong, section tidak dirender (kecuali konten wajib hero).

### S1. Header / Navbar (`header.php`)
- **Layout**: Sticky top, z-index tinggi. Kiri: logo + nama fakultas/universitas
  (2 baris). Tengah/kanan: daftar menu dari `config['nav']`. Paling kanan:
  tombol CTA primer `primary_label`.
- **State**: Saat scroll >20px, navbar memadat (shadow halus). Menu aktif sesuai
  section yang terlihat (opsional, JS intersection observer).
- **Mobile**: Tombol hamburger membuka drawer dari kanan; fokus terkunci di
  drawer; tombol Escape menutup; CTA tetap tersedia di dalam drawer.
- **Spacing**: Tinggi 72px desktop, 64px mobile; item menu berjarak 24px.

### S2. Hero (`sections/hero.php`)
- **Layout**: Full-width, latar `--color-primary` (dapat diganti gambar +
  overlay navy 80%). Kiri: tagline badge, H1 nama fakultas + subjudul, paragraf
  deskripsi singkat, 2 tombol (CTA primer + "Pelajari Lebih Lanjut" ghost ke
  `#about`). Kanan (opsional): ilustrasi/foto atau kartu statistik mengambang.
- **Stats**: Dua badge horizontal di bawah teks: nilai besar aksen emas +
  label putih (`config['stats']`).
- **Responsive**: Mobile menumpuk vertikal, tombol lebar penuh.
- **State**: Jika `stats` kosong, baris badge disembunyikan.

### S3. Tentang Kami: Visi, Misi, Tujuan (`sections/about.php`)
- **Layout**: Latar putih. Eyebrow "Arah dan Tujuan" + H2 "Visi, Misi dan
  Tujuan". Tiga blok berurutan (atau tab di mobile): `01 Visi` (paragraf dalam
  kartu beraksen kiri emas), `02 Misi` (daftar bernomor 2 kolom di desktop),
  `03 Tujuan` (daftar bernomor).
- **State**: Item misi/tujuan dirender dari array `about.json`; item kosong
  tidak ditampilkan.

### S4. Struktur Organisasi (`sections/organization.php`)
- **Layout**: Latar surface. Eyebrow "Tata Kelola Fakultas" + H2 + subjudul.
  Pimpinan utama (`tier=1`) tampil sebagai kartu besar terpusat; jajaran wakil
  (`tier=2`) dalam grid 3 kolom (2 di tablet, 1 di mobile).
- **Card**: Foto persegi/lingkaran di atas, label jabatan kecil aksen, nama
  lengkap + gelar tebal.

### S5. Program Akademik (`sections/programs.php`)
- **Layout**: Eyebrow "Program Akademik" + H2. Grid 2 kolom kartu besar.
- **Card**: Judul program, ringkasan, footer kartu "Gelar Akademik: {degree}"
  dengan badge aksen. Seluruh kartu dapat diklik menuju anchor/detail.
- **State**: Jumlah kolom menyesuaikan jumlah program (1 program = 1 kolom
  terpusat; >2 program = grid 3 kolom).

### S6. Keunggulan / Fitur (`sections/features.php`)
- **Layout**: Eyebrow "Keunggulan Kami" + H2 + subjudul. Grid 3x2 kartu kecil.
- **Card**: Ikon SVG (dari field `icon`), judul, deskripsi singkat.
- **Hover**: Ikon berubah dari aksen ke latar navy teks putih.

### S7. Pratinjau Fasilitas (`sections/facilities.php`)
- **Layout**: Latar surface. Header section + tautan "Lihat Semua Fasilitas →"
  ke `/fasilitas`. Grid 3 kolom (6 item pertama dengan `featured=true`).
- **Card**: Gambar 16:9 (object-fit cover, fallback SVG), judul, ringkasan
  dipotong maksimal 3 baris (`line-clamp`), tautan "Detail →" ke `/fasilitas/{id}`.
- **State**: Jika koleksi kosong, seluruh section dilewati.

### S8. Pratinjau Staf (`sections/staff.php`)
- **Layout**: Header + "Lihat Semua Staff Pengajar →" ke `/staff`. Grid 3 kolom
  (6 item `featured`).
- **Card**: Foto portrait 4:5, nama + gelar, cuplikan keahlian (maks 2 baris),
  tautan "Lihat Profil →".

### S9. Alur Pendaftaran (`sections/admissions.php`)
- **Layout**: Judul "Langkah Menjadi {profesi}" (dari konfigurasi) + 5 kartu
  langkah dalam grid horizontal (scroll horizontal di mobile atau 2-3 kolom).
- **Elemen**: Nomor besar `01`–`05` warna emas, judul langkah, deskripsi singkat,
  garis penghubung antar kartu di desktop.

### S10. Pratinjau Berita (`sections/news.php`)
- **Layout**: Eyebrow "Kabar Kampus" + H2. Grid 3 kolom dari 3 berita terbaru
  (urut `date` desc).
- **Card**: Thumbnail 16:10, badge kategori + tanggal format lokal
  (`10 Desember 2026`), judul 2 baris, excerpt 3 baris, tautan detail.

### S11. CTA Banner Akhir (`sections/cta_banner.php`)
- **Layout**: Pita navy penuh lebar dengan aksen emas, judul ajakan (dari
  konfigurasi), subjudul singkat, tombol "Daftar Sekarang" + tautan email admin.

### S12. Footer (`footer.php`)
- **Layout**: Latar `--color-primary` gelap, teks putih. 4 kolom:
  1. Identitas fakultas + deskripsi singkat + ikon sosial (opsional).
  2. Tautan Cepat (Program Studi, Pendaftaran, Staff Pengajar).
  3. Fasilitas Utama (3 tautan dari `featured` atau konfigurasi).
  4. Kontak (alamat, telepon, email dari `config['contact']`).
- **Baris bawah**: Copyright dinamis `© {tahun} {identity.name} {identity.university}`.

---

## 10. Spesifikasi Halaman Index & Detail

### 10.1 Halaman Index (`/fasilitas`, `/staff`, `/berita`)
- **Header halaman**: Hero kecil (tinggi ~220px, bg primary) berisi H1 + subjudul
  + breadcrumb `Beranda / Fasilitas`.
- **Toolbar**: Chip filter kategori (dibangun otomatis dari nilai unik `category`
  di koleksi). Tidak tampil jika hanya ada 0–1 kategori.
- **Grid**: Sama dengan kartu pratinjau Beranda (3 kolom desktop, 2 tablet, 1 mobile).
- **Paginasi**: 12 item per halaman untuk fasilitas/staf, 9 untuk berita.
  Tombol "Sebelumnya / Berikutnya" + nomor halaman.
- **Empty State**: Muncul bila filter tidak menghasilkan item ("Tidak ada data
  untuk kategori ini") dengan tombol "Reset Filter".

### 10.2 Halaman Detail
- **Breadcrumb**: `Beranda / {Koleksi} / {Judul}`.
- **Judul + Meta**: Kategori (badge), tanggal (khusus berita), judul H1.
- **Media utama**: Gambar 16:9 responsif (atau foto staf + kartu ringkas di
  kolom kiri, deskripsi di kanan untuk profil staf).
- **Body**: Tipografi artikel (`max-width: 760px`), paragraf berjarak 16px.
  Untuk fasilitas: daftar centang `highlights` di bawah deskripsi.
- **Navigasi bawah**: "← Kembali ke Daftar" + "Bagikan" (Web Share API native,
  fallback copy link).
- **Related (opsional)**: 3 item terkait dari koleksi yang sama.

### 10.3 Halaman 404
- Pesan singkat + tombol kembali ke Beranda dan tautan ke Berita/Fasilitas.
- HTTP status code harus `404` (dikirim via `http_response_code(404)`).

---

## 11. Persyaratan Fungsional (FR)

- **FR-1 Konfigurasi**: Seluruh identitas, tema, navigasi, CTA, kontak, dan
  urutan section dimuat dari `config/site.php`.
- **FR-2 Section Dinamis**: Beranda hanya merender section yang ada di
  `home_sections` dan memiliki data.
- **FR-3 Routing**: Router mendukung rute statis, anchor Beranda, dan rute
  detail `/koleksi/{id}`; ID tidak dikenal mengembalikan halaman 404.
- **FR-4 Filter & Paginasi**: Index koleksi mendukung filter kategori via query
  string dan paginasi.
- **FR-5 Sorting Berita**: Berita selalu diurutkan berdasarkan `date` menurun;
  Beranda menampilkan maksimal 3 berita `featured` (fallback 3 terbaru bila
  tidak ada yang di-flag featured).
- **FR-6 SEO**: Setiap halaman menghasilkan `<title>`, `<meta name="description">`,
  Open Graph dasar, dan URL kanonikal dari identitas + konten.
- **FR-7 Fallback Aset**: Logo, foto staf, dan gambar fasilitas yang kosong
  diganti aset placeholder default tanpa broken image.
- **FR-8 Escape Output**: Semua nilai dari konfigurasi/konten lolos fungsi
  `e()` (`htmlspecialchars`) sebelum dicetak ke HTML; hanya field body artikel
  tertentu yang boleh mengandung HTML ter-sanitasi/Markdown.

---

## 12. Persyaratan Non-Fungsional (NFR)

- **NFR-1 Kompatibilitas**: Berjalan di PHP >= 8.3.36 (patched terhadap
  PHP2Shell CVE-2026-109618/109619; versi fixed: 8.2.35 / 8.3.36 / 8.4.27 /
  8.5.12). PHP 8.1 ke bawah TIDAK didukung (EOL, tanpa perbaikan resmi). Tanpa
  dependensi eksternal (Composer hanya opsional). CSS & JS vanilla tanpa build
  step wajib.
- **NFR-2 Performa**: Halaman statis termuat <1.5s pada koneksi 4G; gambar
  memakai `loading="lazy"`, atribut `width`/`height`, dan format WebP bila tersedia.
- **NFR-3 Aksesibilitas**: Semantic HTML5 (`header`, `nav`, `main`, `section`,
  `footer`), skip-link "Lewati ke konten", fokus keyboard terlihat, kontras AA,
  `prefers-reduced-motion` dihormati.
- **NFR-4 Responsif**: Lulus uji tampilan pada lebar 360px, 768px, dan 1440px
  tanpa horizontal scroll.
- **NFR-5 Keamanan**: Tidak ada form upload publik; routing hanya membaca file
  dalam folder `content/` (cegah path traversal pada parameter `{id}`).
- **NFR-6 Reusabilitas**: Repo fakultas baru dibuat hanya dengan mengganti
  `config/site.php`, `content/`, dan `public/assets/img/`.

---

## 13. Checklist Onboarding Fakultas Baru (Cara Pakai Template)

1. Copy folder template ke repo/deploy fakultas baru.
2. Edit `config/site.php`: ganti identitas, kontak, CTA, menu, dan palet warna.
3. Ganti logo & gambar di `public/assets/img/`.
4. Isi file di `content/pages/` (visi-misi, keunggulan, alur pendaftaran).
5. Tambah data `programs/`, `organization/`, `facilities/`, `staff/`, `news/`.
6. Jalankan verifikasi lokal: `php -S localhost:8000 -t public`.
7. Cek Lighthouse (Performance, SEO, Accessibility) + tampilan mobile.

---

## 14. Roadmap Implementasi

- **Fase 1 (Core & Config)**: Struktur folder, `Config`, `Content` loader,
  `Router`, helper escape/format tanggal, `tokens.css` + `base.css`.
- **Fase 2 (Komponen & Beranda)**: Layout, navbar mobile, seluruh 12 section
  Beranda (S1–S12), pengisian data contoh FKUG di folder terpisah `samples/fkug/`.
- **Fase 3 (Halaman Koleksi)**: Index + detail + filter + paginasi untuk
  Fasilitas, Staf, Berita; empty state; halaman 404.
- **Fase 4 (QA & Templating)**: Uji dengan data fakultas kedua (untuk memastikan
  nol hardcoded), audit aksesibilitas/Lighthouse, dokumentasi onboarding.

---

## 15. Kriteria Penerimaan

- Mengubah nama fakultas, warna utama, dan kontak di `config/site.php`
  langsung mengubah tampilan di semua halaman tanpa edit template.
- Menghapus folder `content/news/` tidak menyebabkan error 500 — section
  Berita di Beranda otomatis tersembunyi.
- Membuat instance kedua dengan data fakultas non-kesehatan (mis. Fakultas
  Teknik/Ilmu Komputer) berhasil tampil lengkap hanya dengan mengganti
  `config/` dan `content/`.
- URL `/fasilitas/{id}`, `/staff/{id}`, `/berita/{id}` dapat dibuka langsung;
  ID acak menampilkan halaman 404.
- Lulus uji keyboard navigation (menu mobile, chip filter, paginasi) dan
  tampilan responsif 360px–1440px.


---

## Lampiran A — Audit Tipografi FKUG (pengukuran langsung)

**Metode:** headless Chrome 145 (Windows), viewport 1264×569 dan 390×844,
`getComputedStyle()` per elemen, enumerasi `document.fonts` (FontFaceSet),
pembacaan 2 chunk CSS produksi (`/_next/static/chunks/37s97zmequ9qq.css` 22.461 B
dan `/_next/static/chunks/3rie5635ql3nj.css` 11.904 B), serta pengambilan ulang
CSS Google Fonts yang di-import situs. Diuji di `/`, `/fasilitas`, `/berita`,
`/staff` — hasil identik di keempat halaman.

### A.1 Ringkasan: font apa saja yang dipakai

| # | Keluarga font | Status di browser | Deklarasi CSS untuk |
|---|---|---|---|
| 1 | **Manrope** | **DIMUAT & DIRENDER** | Seluruh teks situs (heading, body, nav, tombol, label, footer) |
| 2 | Plus Jakarta Sans | **Tidak pernah dimuat** (deklarasi mati) | `h1–h3`, `.stats strong`, `.brand b` |
| 3 | Space Grotesk | **Tidak pernah dimuat** (deklarasi mati) | Eyebrow/tag/badge uppercase, `.brand small` |
| 4 | DM Sans | **Tidak pernah dimuat** (deklarasi mati) | `body` dan `blockquote` |

**Kesimpulan:** situs mendeklarasikan **4 keluarga font**, tetapi yang benar-benar
dirender hanya **1 (Manrope)**. Tiga lainnya kalah oleh aturan override berikut
di chunk CSS utama:

```css
@import "https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap";

body,
body :not(svg):not(path):not(line):not(polyline):not(circle):not(rect) {
  font-family: Manrope, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif !important;
}
p, a, span, small, label, td, th {
  letter-spacing: -.008em;
  font-family: Manrope, system-ui, sans-serif;
}
```

Karena selektor `body :not(svg)...` mencakup **semua** descendant body dengan
`!important`, deklarasi `font: 800 52px/1.15 Plus Jakarta Sans`, `font: 700 11px
Space Grotesk`, dan `font-family: DM Sans, sans-serif` tidak pernah menang.
Yang tersisa hanya jejak niat desain awal (3 keluarga: display + label + body),
lalu diflatten menjadi satu keluarga.

Bukti runtime — `document.fonts` hanya berisi Manrope (30 rule `@font-face`:
5 bobot × 6 subset); status `loaded` hanya 4 bobot:

```
Manrope 400 · Manrope 600 · Manrope 700 · Manrope 800   → loaded
Manrope 500                                            → declared, tak pernah dipakai (unloaded)
```

Tidak ada satu pun elemen yang resolve ke keluarga lain. Satu-satunya nilai
non-Manrope di DOM adalah `"Times New Roman"` pada `html/head/meta/link/script/
title` (default UA, tidak pernah terlihat).

### A.2 Spesifikasi Manrope yang dimuat

| Properti | Nilai |
|---|---|
| Sumber | Google Fonts (bukan self-hosted), via `@import` di chunk CSS |
| Request | `family=Manrope:wght@400;500;600;700;800&display=swap` |
| Versi file | `manrope/v23` |
| Format | `woff2` |
| Bobot dideklarasikan | 400, 500, 600, 700, 800 |
| Bobot benar-benar dipakai | 400, 600, 700, 800 (**500 tidak dipakai**) |
| Subset per bobot | 6: `cyrillic-ext`, `cyrillic`, `greek`, `vietnamese`, `latin-ext`, `latin` → 30 `@font-face` |
| Subset yang benar-benar diunduh | **`latin` saja** (konten Indonesia), ±24 KB |
| `font-display` | `swap` |
| `font-style` | `normal` (tanpa italic) |

Enam file `woff2` (dipakai bersama oleh kelima bobot — bukan 30 file terpisah):

```
xn7gYHE41ni1AdIRggqxSuXd.woff2   cyrillic-ext
xn7gYHE41ni1AdIRggOxSuXd.woff2   cyrillic
xn7gYHE41ni1AdIRggSxSuXd.woff2   greek
xn7gYHE41ni1AdIRggixSuXd.woff2   vietnamese
xn7gYHE41ni1AdIRggmxSuXd.woff2   latin-ext
xn7gYHE41ni1AdIRggexSg.woff2     latin
```

### A.3 Skala tipografi terukur (desktop 1264px vs mobile 390px)

| Peran | Selector | Bobot | Desktop | Mobile | Line-height | Letter-spacing |
|---|---|---|---|---|---|---|
| H1 hero | `.hero h1` | 800 | 52px | 34px (≤600px) / 40px (≤900px) | 1.15 | −0.035em (−1.82px) |
| Subjudul hero | `.hero h2` | 600 | 25px | 20px | 1.30 | −0.035em (−0.875px) |
| H2 section | `.section-head h2` | 700 | 36px | 29px | 1.20 | −0.035em (−1.26px) |
| H3 kartu program/berita | `.program-grid h3` | 700 | 20px | 20px | 1.35 | −0.035em (−0.7px) |
| H3 blok visi/misi/tujuan | `.vision-mission-grid h3` | 700 | 25px | 25px | 1.35 | −0.035em |
| Angka statistik | `.stats strong` | 800 | 54px | 42px | normal | normal |
| Label statistik | `.stats span` | 400 | 14px | 14px | normal | −0.008em |
| Body / paragraf hero | `body`, `.hero p` | 400 | 16px | 16px | 1.65 | −0.008em |
| Paragraf visi/misi | `.vision-mission-grid p` | 400 | 16px | 16px | 1.75 | −0.008em |
| Menu navigasi | `header nav a` | 600 | 14px | 14px | normal | −0.008em |
| Tombol CTA | `.btn` | 700 | 16px | 16px | normal | −0.008em |
| Eyebrow / tag | `.section-head > span`, `.tag` | 700 | 11px | 11px | normal | +0.06em, uppercase |
| Badge akreditasi | `.accredit` | 700 | 12px | 12px | normal | +0.05em |
| Nama fakultas (header) | `.brand b` | 700 | 17px | 13px | normal | −0.035em |
| Sub-label header | `.brand small` | 400 | 10px | 9px | normal | −0.008em |
| Meta tanggal berita | `.news-grid small` | 400 | 13.33px | 13.33px | normal | −0.008em |
| Judul kolom footer | `.footer-grid h4` | 700 | 16px | 16px | normal | −0.035em |
| Copyright footer | `.footer-bottom` | 400 | 13px | 13px | normal | normal |

Aturan global yang menghasilkan angka di atas:

```css
h1,h2,h3,h4,h5,h6,.brand b { letter-spacing: -.035em }
h1,h2 { font-weight: 800 }
h3,h4,h5,h6 { font-weight: 700 }
p,a,span,small,label,td,th { letter-spacing: -.008em }
```

### A.4 Breakpoint tipografi

| Breakpoint | Perubahan tipografi |
|---|---|
| ≤900px | `.hero h1` 52→40px; header 90→76px; nav jadi drawer |
| ≤600px | `.hero h1` →34px; `.hero h2` →20px; `.section-head h2` →29px; `.stats strong` →42px; `.brand b` →13px; `.brand small` →9px |
| ≤420px | hanya penataan meta berita; tidak ada perubahan ukuran font |

Situs **tidak memakai `clamp()`/`vw`** — semua ukuran `px` mati per breakpoint,
sehingga skalanya melompat. Rekomendasi template (v1.1):

```css
--fs-h1:         clamp(2.125rem, 1.2rem + 3.2vw, 3.25rem);    /* 34px → 52px */
--fs-h2-section: clamp(1.8125rem, 1.2rem + 2.0vw, 2.25rem);   /* 29px → 36px */
--fs-h2-hero:    clamp(1.25rem, 1.05rem + 0.8vw, 1.5625rem);  /* 20px → 25px */
--fs-stat:       clamp(2.625rem, 1.8rem + 3.4vw, 3.375rem);   /* 42px → 54px */
```

### A.5 Rekomendasi implementasi font di template PHP

1. **Default token:** `--font-sans: 'Manrope', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;`
2. **Self-host, jangan `@import` Google Fonts.** `@import` di dalam CSS membuat
   rantai render-blocking (CSS → CSS → font), menambah 1 RTT ke domain pihak
   ketiga, dan tidak bisa di-preload. FKUG membayar ongkos itu di setiap load.
3. Ambil hanya subset `latin` (atau `latin` + `latin-ext`) format `woff2`,
   deklarasikan manual dengan `unicode-range`, lalu preload:
   ```html
   <link rel="preload" href="/assets/fonts/manrope-latin.woff2" as="font"
         type="font/woff2" crossorigin>
   ```
   Satu file variable `woff2` (±24–30 KB) menutup weight 400–800 sekaligus,
   jauh lebih murah daripada 4 file statis.
4. **Jangan tiru pola 4-keluarga FKUG.** Jika kelak butuh font display terpisah,
   batasi **maksimal 2 keluarga** (display + body) dan pastikan keduanya benar-
   benar dimuat; jangan tinggalkan deklarasi mati seperti Plus Jakarta Sans /
   Space Grotesk / DM Sans.
5. Bobot yang perlu disertakan: **400, 600, 700, 800** (500 tidak terpakai).
6. Fallback wajib `system-ui` agar tidak terjadi FOUT besar bila font gagal dimuat.

---

## Lampiran B — Peta Situs Hasil Mapping (live, 11 Des 2026)

### B.1 Stack yang terdeteksi

| Aspek | Temuan |
|---|---|
| Framework | **Next.js (App Router)** — aset di `/_next/static/chunks/` |
| CSS | 2 chunk global: `37s97zmequ9qq.css` (22.461 B, gaya landing) + `3rie5635ql3nj.css` (11.904 B, gaya halaman inner) |
| Font | Google Fonts via `@import` (Manrope) — lihat Lampiran A |
| Ikon | Inline SVG (bukan icon font) |
| Gambar | 17 `<img>` di beranda, **0 memakai `loading="lazy"`** |
| Script | 1 chunk JS `310vm2bl3xxpt.js` + hydration Next.js |
| Bahasa | `id` |

> PRD ini menargetkan stack **PHP server-rendered**. Next.js di FKUG dicatat
> hanya sebagai referensi markup/desain, bukan target implementasi.

### B.2 Urutan blok beranda (persis seperti DOM)

| # | Section | id / anchor | Kelas | Judul (H1/H2) | Isi | Navigasi |
|---|---|---|---|---|---|---|
| 0 | Header | – | `.landing-header` | – | Logo + nama 2 baris + 6 menu + CTA | sticky, drawer ≤900px |
| 1 | Hero | `#home` | `.hero.hero-slider` | Fakultas Kedokteran Universitas Gunadarma | Badge akreditasi, H2 tagline, 1 paragraf, 2 tombol | CTA eksternal + `#about` |
| 2 | Statistik | – | `.stats` | – | "Unggul / Akreditasi LAM PTKes", "2018 / Tahun Berdiri" | – |
| 3 | Visi, Misi, Tujuan | `#vision-mission` | `.vision-mission-section` | Visi, Misi dan Tujuan | 3 artikel bernomor 01/02/03 | – |
| 4 | Struktur Organisasi | `#organization` | `.organization-section` | Struktur Organisasi | Dekan + 3 wakil dekan (bagan + dialog detail) | – |
| 5 | Program Akademik | `#program` | `.light-section` | Program Akademik | 2 kartu: Kedokteran (S1), Pendidikan Profesi Dokter | – |
| 6 | Keunggulan | `#about` | `.dark-section` | Keunggulan FKUG | 6 kartu keunggulan | – |
| 7 | Fasilitas | `#facility` | `.light-section` | Fasilitas Teknologi & Laboratorium | 6 kartu (Anatomage, DGX A-100, CBT, Lab Biomedik, Perpustakaan, Kontrol OSCE) | kartu → `/fasilitas/{id}` |
| 8 | Staf Pengajar | – (tanpa id) | `.dark-section` | Staf Pengajar FKUG | 6 kartu dosen | kartu → `/staff/{id}` |
| 9 | Alur Pendaftaran | `#register` | `.light-section` | Langkah Menjadi Dokter Masa Depan | 5 langkah 01–05 | – |
| 10 | Berita | `#news` | `.dark-section` | Berita & Kegiatan Terbaru | 3 kartu berita | `/berita/{id}` + `/berita` |
| 11 | CTA penutup | – (tanpa id) | `.cta` | Siap Menjadi Dokter dengan Wawasan Teknologi? | 2 tautan: admission + mailto | eksternal |
| 12 | Footer | – | – | – | 4 blok: identitas, Akademik, Penerimaan, Kampus & Kontak + copyright | anchor + eksternal |

### B.3 Navigasi & tautan eksternal

| Label menu | Target |
|---|---|
| Beranda | `#home` |
| Tentang Kami | `#about` |
| Program Studi | `#program` |
| Fasilitas | `#facility` |
| Pendaftaran | `#register` |
| Berita | `#news` |
| Daftar Sekarang (CTA) | `https://admission.gunadarma.ac.id/tracks/kedokteran` |

Kontak di footer: `Kampus F8 Universitas Gunadarma, Jl. Komp RTM, Tugu,
Cimanggis, Depok` · `(021) 78881112` · `fk@gunadarma.ac.id`.

### B.4 Rute yang ada

| Rute | Status | H1 | Catatan |
|---|---|---|---|
| `/` | 200 | Fakultas Kedokteran Universitas Gunadarma | 12 blok di B.2 |
| `/fasilitas` | 200 | Fasilitas Kampus | index + filter kategori |
| `/fasilitas/{id}` | 200 | nama fasilitas | contoh id: 31, 55, 20, 15, 22, 25 |
| `/staff` | 200 | Staff Pengajar | index + filter |
| `/staff/{id}` | 200 | nama dosen | contoh id: 7–12 |
| `/berita` | 200 | Berita & Kegiatan | index + paginasi |
| `/berita/{id}` | 200 | judul berita | contoh id: 67, 64, 6 |

### B.5 Selisih temuan vs draf PRD (perlu keputusan)

| # | Temuan | Dampak ke PRD |
|---|---|---|
| 1 | Font asli = **Manrope**, bukan Plus Jakarta Sans | §8.2 & `config.font_family` dikoreksi di v1.1 |
| 2 | Menu "Tentang Kami" mengarah ke `#about` yang isinya **Keunggulan FKUG**, bukan Visi/Misi (`#vision-mission`) | Template sebaiknya memisahkan label: "Tentang Kami" → `#vision-mission`, "Keunggulan" → `#about` |
| 3 | Section **Staf Pengajar** dan **CTA penutup** tidak punya `id`/anchor | §9 S8 & S11 tetap valid, tapi tak bisa ditautkan; template wajib beri `id="staff"` dan `id="cta"` |
| 4 | Urutan section live **sama** dengan `home_sections` di §5 (hero → stats → visi/misi → organisasi → program → keunggulan → fasilitas → staf → pendaftaran → berita → CTA) | Konfirmasi: §5 tidak perlu diubah |
| 5 | 17 gambar, **0 lazy-load** | NFR-2 mewajibkan lazy-load — pertahankan NFR, jangan ikuti situs acuan |
| 6 | Bobot 500 dideklarasikan tapi tak terpakai | Template cukup 400/600/700/800 |
| 7 | Semua ukuran font `px` mati, tanpa `clamp()` | §8.2 v1.1 sudah menambahkan rekomendasi `clamp()` |

