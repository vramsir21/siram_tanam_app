<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? html_escape($page_title) : 'Smart Siram' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<div class="app-wrapper">
    <div class="mobile-topbar">
        <span class="fw-bold"><i class="bi bi-droplet-half me-2"></i>Smart Siram</span>
        <button type="button" class="btn btn-outline-light btn-sm" id="toggleSidebar" aria-label="Buka Menu">
            <i class="bi bi-list fs-5"></i>
        </button>
    </div>

    <aside class="sidebar" id="sidebar">
        <div>
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="sidebar-brand mb-0">
                    <i class="bi bi-droplet-half me-2"></i>Smart Siram
                </div>
                <button type="button" class="btn btn-sm text-white d-lg-none" id="closeSidebar" aria-label="Tutup Menu">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="small text-white-50 mb-3">
                <?php if (!empty($is_login)): ?>
                    <i class="bi bi-person-check me-1"></i><?= format_title_text(isset($display_name) ? $display_name : 'Pengguna') ?>
                <?php elseif (!empty($is_guest)): ?>
                    <i class="bi bi-clock-history me-1"></i>Mode Tamu: <?= format_title_text(isset($display_name) ? $display_name : 'Tamu') ?>
                <?php else: ?>
                    <i class="bi bi-person me-1"></i>Pengunjung
                <?php endif; ?>
            </div>
            <hr class="border-light opacity-25">
            <nav class="sidebar-nav">
                <a href="<?= site_url('dashboard') ?>" class="<?= (isset($active_menu) && $active_menu === 'dashboard') ? 'active' : '' ?>">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
                <a href="<?= site_url('sistem-waktu') ?>" class="<?= (isset($active_menu) && $active_menu === 'sistem_waktu') ? 'active' : '' ?>">
                    <i class="bi bi-clock"></i> Sistem Waktu
                </a>
                <a href="<?= site_url('tanaman') ?>" class="<?= (isset($active_menu) && $active_menu === 'tanaman') ? 'active' : '' ?>">
                    <i class="bi bi-flower1"></i> Tanaman
                </a>
                <a href="<?= site_url('area_tanaman') ?>" class="<?= (isset($active_menu) && $active_menu === 'area_tanaman') ? 'active' : '' ?>">
                    <i class="bi bi-grid"></i> Area Tanaman
                </a>
                <a href="<?= site_url('akun_lokal') ?>" class="<?= (isset($active_menu) && $active_menu === 'akun_lokal') ? 'active' : '' ?>">
                    <i class="bi bi-person-badge"></i> Akun Lokal
                </a>
            </nav>
        </div>

        <div class="pt-3 border-top border-light border-opacity-25">
            <?php if (!empty($is_login) || !empty($is_guest)): ?>
                <?= form_open('auth/logout') ?>
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                <?= form_close() ?>
            <?php else: ?>
                <a href="<?= site_url('login') ?>" class="btn btn-light btn-sm w-100 text-success fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </a>
            <?php endif; ?>
        </div>
    </aside>

    <div class="main-content">
        <div class="page-body">
