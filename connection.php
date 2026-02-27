<?php
// ============================================================
//  connection.php — Koneksi Database
//  Saveur Restaurant Management System
// ============================================================

define('DB_HOST',    'localhost');
define('DB_USER',    'root');         // Ganti dengan username MySQL Anda
define('DB_PASS',    '');             // Ganti dengan password MySQL Anda
define('DB_NAME',    'restoran');
define('DB_CHARSET', 'utf8mb4');

// ── Buat koneksi PDO ──────────────────────────────────────
function getDB(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $dsn  = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
    } catch (PDOException $e) {
        // Tampilkan error yang informatif
        http_response_code(500);
        echo '<!DOCTYPE html><html><head><meta charset="UTF-8">
        <style>body{font-family:sans-serif;background:#0f0a06;color:#fca5a5;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0}
        .box{background:#1a1108;border:1px solid rgba(248,113,113,.3);padding:40px;border-radius:16px;max-width:500px;text-align:center}
        h2{color:#f87171;margin-bottom:12px}code{background:rgba(248,113,113,.1);padding:8px 14px;border-radius:8px;display:block;margin:16px 0;font-size:13px;text-align:left}
        </style></head><body><div class="box">
        <h2>⚠️ Koneksi Database Gagal</h2>
        <p>Pastikan MySQL sudah berjalan dan pengaturan berikut sudah benar di <strong>connection.php</strong>:</p>
        <code>DB_HOST: ' . DB_HOST . '<br>DB_USER: ' . DB_USER . '<br>DB_NAME: ' . DB_NAME . '</code>
        <p style="font-size:13px;opacity:.7">Error: ' . htmlspecialchars($e->getMessage()) . '</p>
        </div></body></html>';
        exit;
    }

    return $pdo;
}

// ── Helper Functions ──────────────────────────────────────

/** Format harga ke Rupiah */
function formatHarga(float $harga): string {
    return 'Rp ' . number_format($harga, 0, ',', '.');
}

/** Bersihkan input dari XSS */
function bersihkan(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)));
}

/** Redirect ke URL lain */
function redirect(string $url): never {
    header("Location: $url");
    exit;
}

/** Set pesan flash ke session */
function setFlash(string $tipe, string $pesan): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

/** Ambil dan hapus pesan flash dari session */
function getFlash(): ?array {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/** Daftar kategori yang tersedia */
function daftarKategori(): array {
    return [
        'Makanan Pembuka',
        'Makanan Utama',
        'Pizza & Pasta',
        'Dessert',
        'Minuman',
    ];
}

/** Badge status HTML */
function badgeStatus(string $status): string {
    $map = [
        'tersedia' => ['class' => 'badge-ok',  'label' => 'Tersedia'],
        'habis'    => ['class' => 'badge-er',  'label' => 'Habis'],
    ];
    $b = $map[$status] ?? ['class' => 'badge-nt', 'label' => $status];
    return '<span class="badge ' . $b['class'] . '">' . $b['label'] . '</span>';
}
?>
