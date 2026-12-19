<?php

/*
 | Konfigurasi sidebar. 'route' = route yang sudah aktif, 'slug' = halaman "segera hadir".
 | 'can' = permission yang dibutuhkan agar menu tampil.
 */
return [
    ['title' => 'Dashboard', 'icon' => 'bi-house-door-fill', 'route' => 'dashboard', 'can' => 'dashboard.view'],

    ['title' => 'Perencanaan', 'icon' => 'bi-journal-text', 'can' => 'planning.view', 'children' => [
        ['title' => 'Rencana Kerja Sekolah (RKJM)', 'slug' => 'rkjm'],
        ['title' => 'Rencana Kerja Tahunan (RKT)', 'slug' => 'rkt'],
        ['title' => 'Rencana Kegiatan dan Anggaran (RKA)', 'slug' => 'rka'],
        ['title' => 'Program Sekolah', 'slug' => 'program'],
        ['title' => 'Kegiatan Sekolah', 'slug' => 'kegiatan'],
        ['title' => 'Sub Kegiatan', 'slug' => 'sub-kegiatan'],
        ['title' => 'Target dan Indikator', 'slug' => 'target-indikator'],
    ]],

    ['title' => 'Penganggaran', 'icon' => 'bi-wallet2', 'can' => 'budget.view', 'children' => [
        ['title' => 'Penyusunan Anggaran', 'slug' => 'penyusunan-anggaran'],
        ['title' => 'Rincian Belanja', 'slug' => 'rincian-belanja'],
        ['title' => 'Standar Harga Satuan', 'slug' => 'standar-harga'],
        ['title' => 'Kode Rekening', 'slug' => 'kode-rekening'],
        ['title' => 'Sumber Dana', 'slug' => 'sumber-dana'],
        ['title' => 'Revisi Anggaran', 'slug' => 'revisi-anggaran'],
        ['title' => 'Pergeseran Anggaran', 'slug' => 'pergeseran-anggaran'],
        ['title' => 'Pengesahan Anggaran', 'slug' => 'pengesahan-anggaran'],
    ]],

    ['title' => 'Pelaksanaan', 'icon' => 'bi-cash-coin', 'can' => 'realization.view', 'children' => [
        ['title' => 'Realisasi Anggaran', 'slug' => 'realisasi'],
        ['title' => 'Input Transaksi', 'slug' => 'input-transaksi'],
        ['title' => 'Bukti Pengeluaran', 'slug' => 'bukti-pengeluaran'],
        ['title' => 'Buku Kas Umum', 'slug' => 'bku'],
        ['title' => 'Buku Pembantu Kas', 'slug' => 'bp-kas'],
        ['title' => 'Buku Pembantu Bank', 'slug' => 'bp-bank'],
        ['title' => 'Buku Pembantu Pajak', 'slug' => 'bp-pajak'],
        ['title' => 'Pengelolaan Vendor', 'slug' => 'vendor'],
        ['title' => 'Laporan Kegiatan', 'slug' => 'laporan-kegiatan'],
    ]],

    ['title' => 'Penatausahaan', 'icon' => 'bi-folder-check', 'can' => 'realization.view', 'children' => [
        ['title' => 'Data Penerimaan', 'slug' => 'data-penerimaan'],
        ['title' => 'Data Pengeluaran', 'slug' => 'data-pengeluaran'],
        ['title' => 'Pengelolaan Pajak', 'slug' => 'pajak'],
        ['title' => 'Kas Tunai & Bank', 'slug' => 'kas-bank'],
        ['title' => 'Rekonsiliasi', 'slug' => 'rekonsiliasi'],
        ['title' => 'Pemeriksaan Dokumen', 'slug' => 'pemeriksaan-dokumen'],
    ]],

    ['title' => 'Pelaporan', 'icon' => 'bi-file-earmark-text', 'can' => 'report.view', 'children' => [
        ['title' => 'Laporan RKAS', 'slug' => 'laporan-rkas'],
        ['title' => 'Laporan Realisasi', 'slug' => 'laporan-realisasi'],
        ['title' => 'Laporan Sisa Anggaran', 'slug' => 'laporan-sisa'],
        ['title' => 'Laporan Per Kegiatan / Program', 'slug' => 'laporan-per-kegiatan'],
        ['title' => 'Laporan Per Sumber Dana', 'slug' => 'laporan-sumber-dana'],
        ['title' => 'Laporan Pajak & Tahunan', 'slug' => 'laporan-tahunan'],
    ]],

    ['title' => 'Data Master', 'icon' => 'bi-database', 'can' => 'master.view', 'children' => [
        ['title' => 'Data Sekolah', 'slug' => 'data-sekolah'],
        ['title' => 'Tahun Anggaran', 'slug' => 'tahun-anggaran'],
        ['title' => 'Data Pegawai', 'slug' => 'pegawai'],
    ]],

    ['title' => 'Pengguna & Hak Akses', 'icon' => 'bi-people', 'can' => 'user.manage', 'children' => [
        ['title' => 'Data Pengguna', 'slug' => 'pengguna'],
        ['title' => 'Role dan Permission', 'slug' => 'role-permission'],
        ['title' => 'Riwayat Login', 'slug' => 'riwayat-login'],
    ]],

    ['title' => 'Pengaturan', 'icon' => 'bi-gear-fill', 'can' => 'setting.manage', 'children' => [
        ['title' => 'Profil Sekolah', 'slug' => 'profil-sekolah'],
        ['title' => 'Pengaturan Aplikasi', 'slug' => 'pengaturan-aplikasi'],
        ['title' => 'Backup & Restore', 'slug' => 'backup'],
        ['title' => 'Audit Log', 'slug' => 'audit-log'],
    ]],

    ['title' => 'Bantuan', 'icon' => 'bi-question-circle', 'children' => [
        ['title' => 'Panduan Penggunaan', 'slug' => 'panduan'],
        ['title' => 'FAQ', 'slug' => 'faq'],
        ['title' => 'Tentang Aplikasi', 'slug' => 'tentang'],
    ]],
];
