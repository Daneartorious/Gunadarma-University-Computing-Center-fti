<?php
declare(strict_types=1);

/**
 * Konfigurasi situs Fakultas Teknologi Industri (FTI) — Universitas Gunadarma.
 * Seluruh identitas, tema, navigasi, CTA, dan urutan section dikendalikan dari file ini.
 */
return [
    'identity' => [
        'name'        => 'Fakultas Teknologi Industri',
        'university'  => 'Universitas Gunadarma',
        'short_name'  => 'FTI',
        'tagline'     => 'Inovasi Rekayasa dan Ekosistem Digital Berbasis Kecerdasan Artifisial',
        'description' => 'Mengelola program studi unggulan di bidang rekayasa, informatika, dan agroteknologi yang adaptif, transformatif, dan berorientasi global.',
        'logo'        => '/assets/img/logo-gunadarma.webp',
        'favicon'     => '/assets/img/logo-gunadarma.webp',
        'language'    => 'id',
    ],
    'theme' => [
        'primary'      => '#1b2a4a',
        'primary_dark' => '#14213d',
        'secondary'    => '#253b65',
        'accent'       => '#2563a9',
        'highlight'    => '#facc15',
        'surface'      => '#f3f6fb',
        'surface_2'    => '#e9eff8',
        'text'         => '#14213d',
        'text_muted'   => '#64748b',
        'border'       => '#e2e8f0',
        'radius'       => '12px',
        'font_family'  => "'Plus Jakarta Sans', system-ui, -apple-system, sans-serif",
    ],
    'contact' => [
        'address' => 'Jl. Margonda Raya No.100 Beji, Depok',
        'phone'   => '', // Belum tersedia
        'email'   => '', // Belum tersedia
        'map_url' => '',
    ],
    'cta' => [
        // Dikosongkan sementara karena tautan pendaftaran FTI belum tersedia
        'primary_label' => '',
        'primary_url'   => '',
        'visit_label'   => '',
        'visit_url'     => '',
    ],
    'hero' => [
        'badge'            => 'Universitas Gunadarma',
        'stars'            => 0, // Isi 5 bila ingin menampilkan 5 bintang emas akreditasi
        'highlight_phrase' => 'Teknologi Industri',
        'primary_label'    => 'Lihat Program Studi',
        'primary_url'      => '/#program',
        'secondary_label'  => 'Pelajari Lebih Lanjut',
        'secondary_url'    => '/#about',
        'image'            => '/assets/img/Hero-Section2.webp',
    ],
    'cta_banner' => [
        'eyebrow'         => 'Program Akademik',
        'title'           => 'Jelajahi Bidang Keilmuan di Fakultas Teknologi Industri',
        'subtitle'        => 'Lima program studi yang dirancang untuk menjawab tantangan rekayasa, industri berkelanjutan, dan ekosistem digital.',
        'primary_label'   => 'Lihat Program Studi',
        'primary_url'     => '/#program',
        'secondary_label' => 'Visi & Misi',
        'secondary_url'   => '/#about',
    ],
    'nav' => [
        ['label' => 'Beranda',      'href' => '/#home',         'enabled' => true],
        ['label' => 'Tentang Kami', 'href' => '/#about',        'enabled' => true],
        ['label' => 'Pimpinan',     'href' => '/#organization', 'enabled' => true],
        ['label' => 'Program Studi','href' => '/#program',      'enabled' => true],
        // Aktifkan menu di bawah ini jika data koleksi sudah tersedia:
        // ['label' => 'Fasilitas',   'href' => '/fasilitas',     'enabled' => false],
        // ['label' => 'Staf',        'href' => '/staff',         'enabled' => false],
        // ['label' => 'Berita',      'href' => '/berita',        'enabled' => false],
    ],
    'home_sections' => [
        'hero',
        'stats',
        'about',
        'organization',
        'programs',
        'cta_banner',
        // Section opsional berikut otomatis dirender jika diaktifkan & datanya tersedia:
        // 'features',
        // 'facilities',
        // 'staff',
        // 'admissions',
        // 'news',
    ],
    'stats' => [
        ['value' => 'Unggul', 'label' => 'Akreditasi',    'sublabel' => ''],
        ['value' => '1996',   'label' => 'Tahun Berdiri', 'sublabel' => ''],
        ['value' => '5',      'label' => 'Program Studi', 'sublabel' => ''],
    ],
    'labels' => [
        'about_eyebrow'        => 'Arah dan Tujuan',
        'about_title'          => 'Visi dan Misi',
        'organization_eyebrow' => 'Tata Kelola Fakultas',
        'organization_title'   => 'Susunan Pimpinan',
        'organization_sub'     => 'Jajaran pimpinan Fakultas Teknologi Industri Universitas Gunadarma.',
        'programs_eyebrow'     => 'Program Akademik',
        'programs_title'       => 'Program Studi',
        'programs_sub'         => 'Lima jurusan yang mengintegrasikan disiplin rekayasa dan teknologi digital.',
        'admissions_title'     => 'Langkah Pendaftaran Mahasiswa Baru',
    ],
    'social_links' => [
        // URL resmi media sosial FTI belum tersedia; ikon otomatis disembunyikan bila url kosong
        ['platform' => 'facebook',  'label' => 'Facebook',  'url' => ''],
        ['platform' => 'instagram', 'label' => 'Instagram', 'url' => ''],
        ['platform' => 'twitter',   'label' => 'Twitter',   'url' => ''],
        ['platform' => 'youtube',   'label' => 'YouTube',   'url' => ''],
    ],
];
