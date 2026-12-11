<?php
$admin = current_admin();
$pesanFlash = get_flash();
$pathSekarang = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';

$halamanDashboard = str_ends_with($pathSekarang, '/dashboard.php');
$halamanSiswa = str_contains($pathSekarang, '/siswa/');
$halamanKelas = str_contains($pathSekarang, '/kelas/');
$halamanRekap = str_ends_with($pathSekarang, '/presensi/index.php');
$halamanTap = str_ends_with($pathSekarang, '/presensi/tap.php');
$namaAdmin = $admin['username'] ?? 'Administrator';
$inisialAdmin = strtoupper(substr($namaAdmin, 0, 1));
?>
<aside class="sidebar" id="app-sidebar" aria-label="Navigasi utama">
    <a class="brand" href="<?= e(BASE_URL) ?>/dashboard.php">
        <span class="brand-mark" aria-hidden="true">PS</span>
        <span class="brand-copy">
            <strong>Presensi Siswa</strong>
            <small>Administrasi sekolah</small>
        </span>
    </a>
    <button class="sidebar-close" type="button" data-menu-close aria-label="Tutup menu">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
    </button>

    <div class="sidebar-section">
        <p class="nav-label">MENU UTAMA</p>
        <nav class="nav-list" aria-label="Menu utama">
            <a class="nav-link <?= $halamanDashboard ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>/dashboard.php" <?= $halamanDashboard ? 'aria-current="page"' : '' ?>>
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="4" rx="1.5"/><rect x="13.5" y="10.5" width="7" height="10" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                <span>Dashboard</span>
            </a>
            <a class="nav-link <?= $halamanRekap ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>/presensi/index.php" <?= $halamanRekap ? 'aria-current="page"' : '' ?>>
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3.75h7l4 4v12.5A.75.75 0 0 1 17.25 21h-10.5a.75.75 0 0 1-.75-.75V4.5a.75.75 0 0 1 .75-.75Z"/><path d="M14 4v4h4M8 12h8M8 16h5"/></svg>
                <span>Rekap Presensi</span>
            </a>
            <a class="nav-link <?= $halamanTap ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>/presensi/tap.php" <?= $halamanTap ? 'aria-current="page"' : '' ?>>
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="5" width="17" height="14" rx="2"/><path d="M7.5 9h3M7.5 13h5M16 9v6M18.5 11v2"/></svg>
                <span>Simulasi Tap Kartu</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-section sidebar-section--data">
        <p class="nav-label">DATA MASTER</p>
        <nav class="nav-list" aria-label="Pengelolaan data">
            <a class="nav-link <?= $halamanSiswa ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>/siswa/index.php" <?= $halamanSiswa ? 'aria-current="page"' : '' ?>>
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20"/><circle cx="10" cy="7.5" r="3.5"/><path d="M17 11a3.5 3.5 0 0 0 0-7M20 20v-1.5a3.5 3.5 0 0 0-2.5-3.35"/></svg>
                <span>Data Siswa</span>
            </a>
            <a class="nav-link <?= $halamanKelas ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>/kelas/index.php" <?= $halamanKelas ? 'aria-current="page"' : '' ?>>
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m3 9 9-5 9 5-9 5-9-5Z"/><path d="M6.5 11v5.25c0 .8 2.46 2.75 5.5 2.75s5.5-1.95 5.5-2.75V11M21 9v6"/></svg>
                <span>Data Kelas</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-bottom">
        <div class="user-chip">
            <span class="avatar" aria-hidden="true"><?= e($inisialAdmin) ?></span>
            <span class="user-copy">
                <strong><?= e($namaAdmin) ?></strong>
                <small>Administrator</small>
            </span>
        </div>
        <form method="post" action="<?= e(BASE_URL) ?>/logout.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <button type="submit" class="logout-button">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 4H5.75A1.75 1.75 0 0 0 4 5.75v12.5A1.75 1.75 0 0 0 5.75 20H10M15 16l4-4-4-4M19 12H9"/></svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

<button class="sidebar-backdrop" type="button" data-menu-close aria-label="Tutup menu"></button>

<main class="main-content">
    <header class="topbar">
        <div class="topbar-left">
            <button class="mobile-menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="app-sidebar" aria-label="Buka menu">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <span class="topbar-caption">Sistem Presensi Siswa</span>
        </div>
        <div class="topbar-right">
            <span class="topbar-date"><?= e(date('d-m-Y')) ?></span>
            <span class="topbar-divider" aria-hidden="true"></span>
            <span class="topbar-user"><?= e($namaAdmin) ?></span>
        </div>
    </header>

    <div class="content-area">
        <?php if ($pesanFlash !== null): ?>
            <div class="alert <?= e($pesanFlash['jenis']) ?>" role="status">
                <span class="alert-mark" aria-hidden="true"></span>
                <span><?= e($pesanFlash['pesan']) ?></span>
            </div>
        <?php endif; ?>
