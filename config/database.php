<?php
declare(strict_types=1);

/**
 * Konfigurasi dan koneksi MariaDB menggunakan PDO.
 * BASE_URL ditentukan otomatis dari lokasi folder project di document root.
 * Dengan demikian project tetap berjalan saat folder dipindahkan atau diganti nama.
 */
$projectRoot = realpath(dirname(__DIR__));
$documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
$baseUrl = '';
$baseUrlResolved = false;

if ($projectRoot !== false && $documentRoot !== false) {
    $projectPath = rtrim(str_replace('\\', '/', $projectRoot), '/');
    $documentPath = rtrim(str_replace('\\', '/', $documentRoot), '/');

    if (strcasecmp($projectPath, $documentPath) === 0) {
        $baseUrlResolved = true;
    } elseif (strncasecmp($projectPath, $documentPath . '/', strlen($documentPath) + 1) === 0) {
        $relativePath = substr($projectPath, strlen($documentPath) + 1);
        $segments = array_filter(explode('/', $relativePath), static fn ($segment) => $segment !== '');
        $baseUrl = '/' . implode('/', array_map('rawurlencode', $segments));
        $baseUrlResolved = true;
    }
}

// Fallback untuk konfigurasi server lokal yang tidak mengisi DOCUMENT_ROOT.
if (!$baseUrlResolved) {
    $scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $segments = array_values(array_filter(explode('/', trim($scriptDirectory, '/')), static fn ($segment) => $segment !== ''));

    if ($segments !== [] && in_array(end($segments), ['kelas', 'siswa', 'presensi'], true)) {
        array_pop($segments);
    }

    $baseUrl = $segments === [] ? '' : '/' . implode('/', array_map('rawurlencode', $segments));
}

define('BASE_URL', $baseUrl);

final class Database
{
    private PDO $koneksi;

    public function __construct()
    {
        $host = '127.0.0.1';
        $namaDatabase = 'presensi_siswa';
        $username = 'root';
        $password = '';

        $dsn = "mysql:host={$host};dbname={$namaDatabase};charset=utf8mb4";

        try {
            $this->koneksi = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            error_log('Koneksi database gagal: ' . $exception->getMessage());
            http_response_code(500);
            exit('Koneksi database gagal. Periksa Laragon dan konfigurasi database.');
        }
    }

    public function getKoneksi(): PDO
    {
        return $this->koneksi;
    }
}
