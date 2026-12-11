<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

if (!empty($_SESSION['id_user'])) {
    redirect('presensi/index.php');
}

$kesalahan = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = post_string('username');
    $password = $_POST['password'] ?? '';
    $password = is_string($password) ? $password : '';

    if ($username === '' || $password === '') {
        $kesalahan['login'] = 'Username atau password tidak sesuai.';
    } else {
        $admin = $modelUser->authenticate($username, $password);

        if ($admin !== null) {
            session_regenerate_id(true);

            $_SESSION['id_user'] = $admin['id_user'];
            $_SESSION['username'] = $admin['username'];

            redirect('presensi/index.php');
        }

        // Pesan umum tidak membocorkan apakah username atau password yang salah.
        $kesalahan['login'] = 'Username atau password tidak sesuai.';
    }
}

$pesanFlash = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Sistem Presensi Siswa</title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css?v=<?= (int) filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>
<body class="auth-page">
    <main class="auth-layout">
        <section class="auth-intro" aria-label="Informasi aplikasi">
            <div class="brand-mark" aria-hidden="true">PS</div>
            <div class="auth-intro-copy">
                <p class="eyebrow">PRESENSI SISWA</p>
                <h2>Pencatatan kehadiran, lebih tertata.</h2>
                <p>Kelola data siswa, kelas, dan catatan presensi melalui satu halaman administrasi.</p>
            </div>
            <small class="auth-intro-foot">Sistem Administrasi Sekolah</small>
        </section>

        <section class="auth-card" aria-labelledby="login-title">
            <p class="eyebrow">AREA ADMINISTRATOR</p>
            <h1 id="login-title">Selamat datang</h1>
            <p class="muted">Masuk menggunakan akun administrator untuk melanjutkan.</p>

            <?php if ($pesanFlash !== null): ?>
                <div class="alert <?= e($pesanFlash['jenis']) ?>" role="status">
                    <span class="alert-mark" aria-hidden="true"></span>
                    <span><?= e($pesanFlash['pesan']) ?></span>
                </div>
            <?php endif; ?>

            <?php if (isset($kesalahan['login'])): ?>
                <div class="alert error" role="alert">
                    <span class="alert-mark" aria-hidden="true"></span>
                    <span><?= e($kesalahan['login']) ?></span>
                </div>
            <?php endif; ?>

            <form method="post" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                <label>
                    Username
                    <input
                        type="text"
                        name="username"
                        value="<?= e($username) ?>"
                        maxlength="50"
                        autocomplete="username"
                        placeholder="Masukkan username"
                        required
                    >
                </label>

                <label>
                    Password
                    <input
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        required
                    >
                </label>

                <button type="submit" class="button primary full">Masuk ke aplikasi</button>
            </form>
            <p class="auth-note">Akses ini khusus untuk administrator.</p>
        </section>
    </main>
</body>
</html>
