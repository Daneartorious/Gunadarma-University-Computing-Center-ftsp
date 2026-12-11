<?php
declare(strict_types=1);

/**
 * Konfigurasi situs Fakultas Teknik Sipil dan Perencanaan (FTSP) — Universitas Gunadarma.
 * Seluruh identitas, tema, navigasi, CTA, dan urutan section dikendalikan dari file ini.
 */
return [
    'identity' => [
        'name'        => 'Fakultas Teknik Sipil dan Perencanaan',
        'university'  => 'Universitas Gunadarma',
        'short_name'  => 'FTSP',
        'tagline'     => 'Memadukan Rekayasa Sipil, Arsitektur, dan Desain Ruang Berbasis Teknologi',
        'description' => 'Mengelola program studi unggulan di bidang teknik arsitektur, teknik sipil, dan desain interior yang inovatif dan berkelanjutan.',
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
        'address' => 'Kelapa Dua Cimanggis, Jalan Akses UI, RT.8/RW.1, Tugu, Depok, Kec. Cimanggis, Jawa Barat, 16451',
        'phone'   => '', // Belum tersedia
        'email'   => '', // Belum tersedia
        'map_url' => '',
    ],
    'cta' => [
        'primary_label' => '',
        'primary_url'   => '',
        'visit_label'   => '',
        'visit_url'     => '',
    ],
    'hero' => [
        'badge'            => 'Universitas Gunadarma',
        'stars'            => 0,
        'highlight_phrase' => 'Teknik Sipil dan Perencanaan',
        'primary_label'    => 'Lihat Program Studi',
        'primary_url'      => '/#program',
        'secondary_label'  => 'Pelajari Lebih Lanjut',
        'secondary_url'    => '/#about',
        'image'            => '/assets/img/Hero-Section2.webp',
    ],
    'cta_banner' => [
        'eyebrow'         => 'Program Akademik',
        'title'           => 'Jelajahi Bidang Keilmuan di Fakultas Teknik Sipil dan Perencanaan',
        'subtitle'        => 'Tiga program studi yang mengintegrasikan rekayasa infrastruktur, arsitektur, dan perancangan ruang berkelanjutan.',
        'primary_label'   => 'Lihat Program Studi',
        'primary_url'     => '/#program',
        'secondary_label' => 'Visi & Misi',
        'secondary_url'   => '/#about',
    ],
    'nav' => [
        ['label' => 'Beranda',       'href' => '/#home',         'enabled' => true],
        ['label' => 'Tentang Kami',  'href' => '/#about',        'enabled' => true],
        ['label' => 'Pimpinan',      'href' => '/#organization', 'enabled' => true],
        ['label' => 'Program Studi', 'href' => '/#program',      'enabled' => true],
    ],
    'home_sections' => [
        'hero',
        'stats',
        'about',
        'organization',
        'programs',
        'cta_banner',
    ],
    'stats' => [
        ['value' => 'Unggul', 'label' => 'Akreditasi',    'sublabel' => ''],
        ['value' => '—',      'label' => 'Tahun Berdiri', 'sublabel' => ''],
        ['value' => '3',      'label' => 'Program Studi', 'sublabel' => ''],
    ],
    'labels' => [
        'about_eyebrow'        => 'Arah dan Tujuan',
        'about_title'          => 'Visi dan Misi',
        'organization_eyebrow' => 'Tata Kelola Fakultas',
        'organization_title'   => 'Susunan Pimpinan',
        'organization_sub'     => 'Jajaran pimpinan Fakultas Teknik Sipil dan Perencanaan Universitas Gunadarma.',
        'programs_eyebrow'     => 'Program Akademik',
        'programs_title'       => 'Program Studi',
        'programs_sub'         => 'Tiga jurusan yang memadukan ilmu perencanaan, rekayasa struktur, dan teknologi informasi.',
        'admissions_title'     => 'Langkah Pendaftaran Mahasiswa Baru',
    ],
    'social_links' => [
        ['platform' => 'facebook',  'label' => 'Facebook',  'url' => ''],
        ['platform' => 'instagram', 'label' => 'Instagram', 'url' => ''],
        ['platform' => 'twitter',   'label' => 'Twitter',   'url' => ''],
        ['platform' => 'youtube',   'label' => 'YouTube',   'url' => ''],
    ],
];
