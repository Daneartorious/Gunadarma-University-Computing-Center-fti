# Mapping Konten FTI → Template PRD-Development

Sumber : https://fti.gunadarma.ac.id/
Acuan template : `../gucc-web-fk/PRD-Development.md`
Tujuan : Memetakan isi teks situs FTI ke struktur konfigurasi, content
collection, dan penempatan section (S1–S12) pada template. Palet warna diabaikan.

---

## 1. Ringkasan Kecocokan

Situs FTI jauh lebih sederhana dibanding FKUG. Dari 12 section template,
FTI hanya memiliki isi untuk 5 bagian (Navbar, Hero/Banner, About, Organization,
Programs, dan Footer). Section sisanya tidak memiliki sumber data di halaman
utama FTI dan harus dinonaktifkan lewat `home_sections` — bukan diisi data karangan.

| Section Template (PRD-D)       | Ada di FTI? | Sumber data FTI |
|--------------------------------|:-----------:|-----------------|
| S1 Navbar                      | Parsial     | Logo saja; menu dibuat mengikuti section template |
| S2 Hero                        | Parsial     | Gambar banner + nama fakultas (tanpa tagline teks) |
| S2 Stats (Akreditasi/Tahun)    | Tidak       | — |
| S3 About (Visi & Misi)         | Ya          | Kartu VISI & MISI (5 poin) |
| S3 About (Tujuan)              | Tidak       | — |
| S4 Struktur Organisasi         | Ya          | "Susunan Pimpinan" (Dekan + 3 Wakil Dekan) |
| S5 Program Akademik (Jurusan)  | Ya          | 5 kartu Jurusan + tautan "Kunjungi Situs" |
| S6 Keunggulan / Fitur          | Tidak       | — |
| S7 Fasilitas (+ index/detail)  | Tidak       | — |
| S8 Staf Pengajar (+ index/detail)| Tidak     | — (hanya pimpinan fakultas) |
| S9 Alur Pendaftaran            | Tidak       | — |
| S10 Berita (+ index/detail)    | Tidak       | — (ada di sub-situs jurusan, bukan beranda FTI) |
| S11 CTA Banner                 | Tidak       | — |
| S12 Footer                     | Ya          | Alamat, daftar jurusan, ikon sosial, copyright |

---

## 2. Konfigurasi (`config/site.php`) — Hasil Mapping

```php
return [
  'identity' => [
    'name'        => 'Fakultas Teknologi Industri',
    'university'  => 'Universitas Gunadarma',
    'short_name'  => 'FTI',
    'tagline'     => '', // Tidak tersedia di situs FTI
    'description' => 'Fakultas Teknologi Industri Universitas Gunadarma.',
    'logo'        => '/assets/img/logo-gunadarma.webp', // dari Logo Gunadarma.webp
    'favicon'     => '/assets/img/favicon.png',
    'language'    => 'id',
  ],
  // 'theme' => dipertahankan default template (tidak dibahas di sini)
  'contact' => [
    'address' => 'Jl. Margonda Raya No.100 Beji, Depok',
    'phone'   => '', // Tidak tersedia di situs FTI
    'email'   => '', // Tidak tersedia di situs FTI
    'map_url' => '',
  ],
  'cta' => [
    'primary_label' => '', // Tidak ada CTA pendaftaran di beranda FTI
    'primary_url'   => '',
    'visit_label'   => '',
    'visit_url'     => '',
  ],
  'nav' => [
    ['label' => 'Beranda',       'href' => '/#home',     'enabled' => true],
    ['label' => 'Tentang Kami',  'href' => '/#about',    'enabled' => true],
    ['label' => 'Pimpinan',      'href' => '/#organization', 'enabled' => true],
    ['label' => 'Jurusan',       'href' => '/#program',  'enabled' => true],
  ],
  // Hanya section yang memiliki konten di FTI
  'home_sections' => [
    'hero',
    'about',
    'organization',
    'programs',
    // 'stats', 'features', 'facilities', 'staff',
    // 'admissions', 'news', 'cta_banner' => dinonaktifkan
  ],
  'stats' => [],
  'social_links' => [
    // Di situs FTI hanya berupa ikon gambar tanpa tautan URL
    ['platform' => 'facebook',  'url' => ''],
    ['platform' => 'instagram', 'url' => ''],
    ['platform' => 'twitter',   'url' => ''],
    ['platform' => 'youtube',   'url' => ''],
  ],
];
```

---

## 3. Mapping Detail Isi Teks per Section

### S1. Navbar (`layout.php`)
- **Data template**: Logo kiri + menu horizontal + CTA kanan.
- **Data FTI**: Hanya `LogoHitam.png` di navbar putih, tanpa menu dan tanpa CTA.
- **Penempatan**: Logo masuk ke slot logo navbar; menu diisi anchor dari
  `config['nav']`; slot CTA disembunyikan karena `cta.primary_url` kosong.

### S2. Hero (`sections/hero.php`)
- **Data template**: Eyebrow, H1, paragraf deskripsi, 2 tombol, 2 statistik.
- **Data FTI**: Gambar `Bannerfti.png` sebagai banner penuh lebar (sementara menggunakan placeholder SVG sampai aset banner tersedia).
- **Penempatan**:
  - Background/gambar hero: placeholder SVG (nantinya `Bannerfti.png`).
  - H1: `Fakultas Teknologi Industri`
  - Subjudul: `Universitas Gunadarma`
  - Deskripsi/CTA/stats: dikosongkan/dinonaktifkan karena tidak ada di sumber.

### S3. About (`content/pages/about.json` → `sections/about.php`)
- **Data template**: Blok `01 Visi`, `02 Misi`, `03 Tujuan`.
- **Data FTI**: Tersedia Visi dan Misi; Tujuan tidak ada.
- **Penempatan**: Di situs asli, Visi + Susunan Pimpinan digabung dalam satu
  kartu kiri dan Misi di kartu kanan. Di template, dipisah menjadi section
  `about` (Visi & Misi) dan section `organization` (Pimpinan) agar konsisten.

```json
{
  "vision": "Pada tahun 2027 Fakultas Teknologi Industri menjadi pengelola program studi berorientasi global dan berkontribusi dalam pembangunan berkelanjutan melalui tata kelola dan tri dharma perguruan tinggi yang adaptif, transformatif, dan inovatif dalam mendukung daya saing nasional khususnya pada bidang keilmuan Informatika, Teknik Industri, Teknik Mesin, Teknik Elektro dan Agroteknologi yang berbasiskan kecerdasan artifisial.",
  "missions": [
    "Menyelenggarakan pendidikan tinggi di bidang Informatika, Teknik Elektro, Teknik Mesin, Teknik Industri dan Agroteknologi yang inovatif dan transformatif untuk menghasilkan SDM unggul yang mendukung program Indonesia maju pada ekosistem digital",
    "Menciptakan suasana akademik yang mendukung terselenggaranya kegiatan penelitian unggulan dalam bidang Informatika, Teknik Elektro, Teknik Mesin, Teknik Industri dan Agroteknologi yang mendorong pengembangan dan penyebarluasan IPTEKS di tingkat nasional dan internasional.",
    "Menyelenggarakan kegiatan pengabdian kepada masyarakat yang mendukung peningkatan kualitas hidup masyarakat, perekonomian nasional dan pelestarian lingkungan yang seimbang dan berkelanjutan.",
    "Menyelenggarakan kemitraan nasional dan internasional yang mendukung penguatan identitas nasional dan jati diri bangsa di lingkungan global",
    "Menerapkan tata kelola yang baik, modern, adaptif dan transformatif dalam pengembangan ekosistem digital yang bersifat multidisiplin ilmu untuk peningkatan kinerja institusi"
  ],
  "goals": []
}
```

Catatan: typo dari situs asli ("Tekonologi", "kualtiatas", "Beiji") sudah diperbaiki.

### S4. Struktur Organisasi (`content/organization/*.json` → `sections/organization.php`)
- **Data template**: Pimpinan utama (`tier=1`) + wakil (`tier=2`), foto opsional.
- **Data FTI**: Judul "Susunan Pimpinan Fakultas Teknologi Industri".

| `id`         | `tier` | `role`          | `name` |
|--------------|:------:|-----------------|--------|
| `dekan`      | 1      | Dekan           | Prof. Dr. Ing. Adang Suhendra, S.Si,S.Kom,M.Sc. |
| `wadek-1`    | 2      | Wakil Dekan I   | Prof. Dr. Ir. Ridwan,S.T., M.T., IPM, ASEAN Eng |
| `wadek-2`    | 2      | Wakil Dekan II  | Dr. Dwi Asih Haryanti, SE, MM |
| `wadek-3`    | 2      | Wakil Dekan III | Dr. Mufid Nilmada, S.Si,MMSI |

- **Penempatan layout**: Dekan tampil sebagai kartu utama terpusat; 3 Wakil
  Dekan tampil dalam grid 3 kolom di bawahnya. Foto memakai placeholder avatar
  karena situs FTI tidak menyediakan foto pimpinan.

### S5. Program Akademik / Jurusan (`content/programs/*.json` → `sections/programs.php`)
- **Data template**: Grid kartu (di FKUG 2 program; di FTI 5 jurusan).
- **Penempatan layout**: Template menangani >2 program dengan grid 3 kolom
  (desktop), 2 kolom (tablet), 1 kolom (mobile). Gambar kartu sementara menggunakan
  ikon / placeholder SVG sampai aset jurusan (`Elektro.jpg`, `Industri.jpg`, `Infor.jpg`, `mesin.jpg`, `agro.jpg`) tersedia.
- **Field `degree`**: Tidak tersedia di beranda FTI → tampilkan baris gelar
  hanya jika diisi, jangan diisi tebakan. Gunakan field tambahan `url` untuk
  tombol "Kunjungi Situs".

```json
[
  {
    "id": "teknik-elektro",
    "title": "Teknik Elektro",
    "degree": "",
    "summary": "Penyelenggaraan pendidikan Teknik Elektro oleh Yayasan Pendidikan Gunadarma adalah bentuk pengabdian kepada masyarakat untuk menyediakan tenaga profesional pada bidang tersebut.",
    "url": "https://fti.gunadarma.ac.id/elektro",
    "order": 1
  },
  {
    "id": "teknik-industri",
    "title": "Teknik Industri",
    "degree": "",
    "summary": "Teknik Industri adalah bidang ilmu yang mencakup kegiatan desain, peningkatan kinerja dan instalasi suatu sistem terintegrasi (integral) yang terdiri dari manusia, bahan, informasi, peralatan dan energy.",
    "url": "https://fti.gunadarma.ac.id/industri",
    "order": 2
  },
  {
    "id": "informatika",
    "title": "Informatika",
    "degree": "",
    "summary": "Prodi Informatika dengan reputasi internasional dan jaringan global yang berfokus pada Rekayasa Perangkat Lunak, Multimedia, dan Jaringan Komputer untuk mengikuti perkembangan zaman.",
    "url": "https://fti.gunadarma.ac.id/informatika",
    "order": 3
  },
  {
    "id": "teknik-mesin",
    "title": "Teknik Mesin",
    "degree": "",
    "summary": "Teknik Mesin Universitas Gunadarma yang berdiri pada tahun 1996 memiliki peminatan Teknik Mesin Umum, yang memuat seluruh peminatan yang biasa ada pada Jurusan Teknik Mesin, yaitu peminatan: Material Teknik dan Manufaktur, konversi energi serta Mesin Konstruksi.",
    "url": "https://fti.gunadarma.ac.id/mesin",
    "order": 4
  },
  {
    "id": "agroteknologi",
    "title": "Agroteknologi",
    "degree": "",
    "summary": "Jurusan Agroteknologi membekali mahasiswa dengan pengetahuan dan keterampilan yang diperlukan untuk mengembangkan teknologi pertanian yang berkelanjutan, meningkatkan produktivitas tanaman, dan memajukan sektor pertanian.",
    "url": "https://fti.gunadarma.ac.id/agrotek",
    "order": 5
  }
]
```

### S6–S11. Section Tanpa Data di Beranda FTI
- **Keputusan**: Tidak dibuatkan file konten palsu.
- **Efek di template**:
  - Section dihapus dari `home_sections` sehingga tidak dirender di Beranda.
  - Menu navigasi terkait (Fasilitas, Pendaftaran, Berita) disembunyikan.
  - Jika suatu hari URL `/fasilitas` atau `/berita` diakses, halaman index
    menampilkan *Empty State* ("Belum ada data") — bukan error 500.

### S12. Footer (`footer.php`)
- **Kolom 1 (Identitas & Alamat)**: `Logo Gunadarma.webp` (`/assets/img/logo-gunadarma.webp`) + alamat `Jl. Margonda Raya No.100 Beji, Depok`. (Aset gambar lain sementara memakai ikon / placeholder SVG).
- **Kolom 2 (Tautan Cepat)**: Diisi dari `config['nav']` (Beranda, Tentang Kami,
  Pimpinan, Jurusan). Daftar 5 jurusan di footer asli bisa dipertahankan sebagai
  sub-daftar tautan ke sub-situs masing-masing.
- **Kolom 3 (Fasilitas Utama)**: Dinonaktifkan (tidak ada data fasilitas).
- **Kolom 4 (Hubungi Kami)**: Ikon Facebook, Instagram, Twitter, YouTube dari
  `social_links`. URL belum ada di HTML asli → butuh konfirmasi tautan resmi.
- **Baris bawah**: `Copyright © {tahun_berjalan} Fakultas Teknologi Industri
  Universitas Gunadarma` (menggantikan `Copyright @ 2023` hardcoded).

---

## 4. Temuan untuk Penyempurnaan Template (Feedback Fase 4)

Hasil mencocokkan FTI dengan PRD-Development menemukan 3 celah kecil di template:

1. **Field `url` pada `programs`**: PRD-D mengasumsikan program punya halaman
   detail internal. FTI mengarahkan kartu jurusan ke sub-situs eksternal/jalur
   (`/elektro`, `/informatika`, dst.). Tambahkan field opsional `url` di skema
   `programs`; jika terisi, tombol kartu memakai tautan tersebut alih-alih
   halaman detail internal.
2. **Visibilitas tombol CTA & baris gelar**: Navbar, Hero, dan kartu Program
   perlu memeriksa nilai kosong (`cta.primary_url`, `programs[].degree`,
   `social_links[].url`) dan menyembunyikan elemen tersebut, bukan menampilkan
   tombol kosong.
3. **Section `goals` opsional**: Blok `03 Tujuan` di `sections/about.php` harus
   bisa dilewati bila `goals` kosong (FTI hanya memiliki Visi dan Misi).

---

## 5. Data Lengkap (Hasil Pencarian)

Data di bawah dikumpulkan dari situs resmi UG (`gunadarma.ac.id`, sub-situs FTI,
`dirjamtu.gunadarma.ac.id`, `pendaftaran.gunadarma.ac.id`) pada Desember 2026.
Setiap butir diberi sumber untuk verifikasi.

### 5.1 Tagline / Moto UG (untuk Hero FTI)
| Item | Nilai | Sumber |
|------|-------|--------|
| Meta description | `Fakultas Teknologi Industri Universitas Gunadarma.` | situs FTI |
| Tagline identitas universitas | `Gunadarma untuk Indonesia` (berlaku sejak 1 Januari 2024; sebelumnya: `Masa Depan Diraih Saat Ini`) | Wikipedia UG |
| Nama lengkap | `Fakultas Teknologi Industri` | situs FTI |

### 5.2 Kontak & Alamat FTI (per jurusan)
| Jurusan | Alamat / Lokasi | Telepon | Email | Sumber |
|---------|-----------------|---------|-------|--------|
| FTI (beranda) | Jl. Margonda Raya No.100 Beiji, Depok | — | — | footer FTI |
| Teknik Elektro | Gunadarma Kampus Depok, Sekretariat Jurusan D421 | — | `Sekprodielektro@gunadarma.ac.id` | `/elektro/kontak/` |
| Teknik Industri | Jl. Margonda Raya No.100, Pondok Cina, Depok; Ruangan D421 | — | `adm.jurtekindustri@gmail.com` (admin jurusan), `pstind@gunadarma.ac.id` (sidang TA) | `/industri/?page_id=516` |
| Teknik Mesin | Kampus D, Jl. Margonda Raya No.100 Depok; Sekretariat Gedung 4 Lt.2 Ruang 422 | (021) 29428935 | — | `/mesin/kontak-kami/` |
| Informatika | — | — | `t.informatika@gunadarma.ac.id` | dirjamtu UG |
| Agroteknologi | — | — | `agrotek@gunadarma.ac.id` | dirjamtu UG |
| Kontak universitas | Jl. Margonda Raya 100, Depok | Call Center `1500158`, +62 (21) 78881112 | `mediacenter@gunadarma.ac.id`, PPMB `ppmb@gunadarma.ac.id` | gunadarma.ac.id |

### 5.3 Akreditasi Program Studi FTI
| Program Studi | Strata | Akreditasi | No. SK | Berlaku s.d. | Sumber |
|---------------|:------:|------------|--------|:------------:|--------|
| Informatika | S1 | Unggul (LAM-INFOKOM) | 100/SK/LAM-INFOKOM/Ak/S/VIII/2024 | 07/08/2029 | dirjamtu UG |
| Teknik Elektro | S1 | Unggul (BAN-PT) | 8659/SK/BAN-PT/Ak-PPJ/S/VI/2021 | 11/06/2026 | dirjamtu UG |
| Teknik Industri | S1 | Unggul (LAM Teknik) | 0246/SK/LAM Teknik/VIII/2023 | 20/08/2028 | dirjamtu UG |
| Teknik Mesin | S1 | A (BAN-PT) | — (perlu verifikasi) | — | kabarbanten UG |
| Agroteknologi | S1 | Baik Sekali (BAN-PT) | 6584/SK/BAN-PT/Ak.KP/S/XI/2024 | 20/12/2028 | dirjamtu UG |

> Catatan: template `stats` bisa diisi per fakultas (mis. "5 Program Studi", "Unggul",
> "Berdiri 1996"). Tahun berdiri FTI dikelola sebagai bagian UG (didirikan 7 Agustus
> 1981; FTI sendiri eksis sejak pembentukan fakultas UG).

### 5.4 CTA Pendaftaran (S1/D3)
| Item | Nilai | Sumber |
|------|-------|--------|
| Portal pendaftaran | `https://pendaftaran.gunadarma.ac.id` (jenjang S1 & D3) | pendaftaran.gunadarma.ac.id |
| Info Penerimaan Mahasiswa Baru | `https://admission.gunadarma.ac.id/` | sub-situs Teknik Mesin |
| Kontak PMB | Call Center `1500158`; counter PPMB di kampus UG | gunadarma.ac.id |

### 5.5 Media Sosial Resmi UG
| Platform | Akun / URL | Sumber |
|----------|------------|--------|
| Instagram | `https://www.instagram.com/gunadarma/` | footer sub-situs Mesin, studentSite |
| YouTube (UGTV) | `https://www.youtube.com/@UNIVERSITASGUNADARMATV` | footer sub-situs Mesin |
| Facebook | akun resmi Universitas Gunadarma (URL perlu konfirmasi) | linktr.ee/univgunadarma |
| X (Twitter) | `@gunadarma_` (URL perlu konfirmasi) | Scribd profil UG |
| LinkedIn | Gunadarma University | profiler UG |

> Catatan: beranda FTI menampilkan ikon Facebook/Instagram/Twitter/YouTube tanpa
> tautan `href`. Pastikan URL sosial resmi fakultas (jika ada) atau gunakan akun
> universitas di atas.

---

## 6. Sisa Data yang Masih Perlu Dilengkapi Pemilik Konten

- Foto Dekan & Wakil Dekan I–III (tidak tersedia publik di web FTI).
- Konfirmasi gelar akademik per jurusan (inferensi: Informatika = S.Kom,
  Teknik/Industri/Elektro/Mesin = S.T., Agroteknologi = S.P. — perlu konfirmasi).
- Tautan Facebook/X/LinkedIn final yang dikelola resmi FTI.
- Telepon/email sekretariat FTI tingkat fakultas (di web hanya tersedia per jurusan).
- Konfirmasi koreksi typo teks Visi ("Tekonologi") dan Misi poin 3 ("kualtiatas").
