<?php
// ============================================================
//  hapus.php — Hapus Menu
//  Saveur Restaurant Management System
// ============================================================

require_once 'connection.php';
session_start();

$db = getDB();

// ── Ambil ID dari URL ─────────────────────────────────────
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    setFlash('error', 'ID menu tidak valid.');
    redirect('index.php');
}

// ── Ambil data menu ────────────────────────────────────────
$stmt = $db->prepare("SELECT * FROM menu WHERE id = ?");
$stmt->execute([$id]);
$menu = $stmt->fetch();

if (!$menu) {
    setFlash('error', 'Menu tidak ditemukan atau sudah dihapus.');
    redirect('index.php');
}

// ── Proses Hapus (jika tombol konfirmasi diklik) ──────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['konfirmasi_hapus'])) {
    // Verifikasi ID cocok (keamanan tambahan)
    if ((int)$_POST['id'] === $id) {
        $stmt = $db->prepare("DELETE FROM menu WHERE id = ?");
        $stmt->execute([$id]);

        setFlash('success', "Menu \"" . htmlspecialchars($menu['nama']) . "\" berhasil dihapus! 🗑️");
        redirect('index.php');
    } else {
        setFlash('error', 'Terjadi kesalahan saat menghapus. Coba lagi.');
        redirect('index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Menu: <?= htmlspecialchars($menu['nama']) ?> — Saveur Restaurant</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ══ NAVBAR ══════════════════════════════════════════════ -->
<nav class="navbar">
    <div class="nav-brand">
        <div class="nav-logo">S</div>
        <div>
            <span class="nav-title">Saveur</span>
            <span class="nav-sub">Restaurant</span>
        </div>
    </div>
    <div class="nav-links">
        <a href="index.php" class="nav-link"><i class="fas fa-home"></i> Dashboard</a>
        <a href="tambah.php" class="nav-link"><i class="fas fa-plus"></i> Tambah Menu</a>
    </div>
    <button class="nav-mob" onclick="toggleNav()"><i class="fas fa-bars"></i></button>
</nav>

<div class="container" style="max-width:600px">

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
        <span class="bc-sep"><i class="fas fa-chevron-right"></i></span>
        <span class="bc-danger">Hapus Menu</span>
    </div>

    <!-- ══ KONFIRMASI HAPUS ══════════════════════════════════ -->
    <div class="form-card danger-card">

        <!-- Warning Icon -->
        <div class="danger-header">
            <div class="danger-icon">
                <i class="fas fa-trash-can"></i>
            </div>
            <h1 class="danger-title">Konfirmasi Hapus Menu</h1>
            <p class="danger-subtitle">Tindakan ini <strong>tidak dapat dibatalkan</strong>. Menu akan dihapus secara permanen dari database.</p>
        </div>

        <!-- Detail Menu yang akan dihapus -->
        <div class="delete-preview">
            <div class="delete-preview-icon"><?= strtoupper(substr($menu['nama'], 0, 1)) ?></div>
            <div class="delete-preview-body">
                <div class="delete-preview-kat"><?= htmlspecialchars($menu['kategori']) ?></div>
                <div class="delete-preview-nama"><?= htmlspecialchars($menu['nama']) ?></div>
                <div class="delete-preview-desc"><?= htmlspecialchars(substr($menu['deskripsi'] ?? '', 0, 100)) ?><?= strlen($menu['deskripsi'] ?? '') > 100 ? '…' : '' ?></div>
                <div class="delete-preview-meta">
                    <span class="meta-item">
                        <i class="fas fa-money-bill-wave"></i>
                        <?= formatHarga($menu['harga']) ?>
                    </span>
                    <span class="meta-item">
                        <i class="fas fa-boxes-stacked"></i>
                        Stok: <?= $menu['stok'] ?>
                    </span>
                    <span class="meta-item">
                        <?= badgeStatus($menu['status']) ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Warning list -->
        <div class="alert alert-warning">
            <i class="fas fa-triangle-exclamation"></i>
            <div>
                <strong>Perhatian:</strong>
                <ul style="margin:6px 0 0 16px;font-size:13px">
                    <li>Data menu "<strong><?= htmlspecialchars($menu['nama']) ?></strong>" akan dihapus permanen</li>
                    <li>Data yang sudah dihapus tidak bisa dikembalikan</li>
                    <li>Pastikan menu ini tidak sedang digunakan di sistem lain</li>
                </ul>
            </div>
        </div>

        <!-- Form konfirmasi -->
        <form method="POST" action="hapus.php?id=<?= $id ?>">
            <input type="hidden" name="konfirmasi_hapus" value="1">
            <input type="hidden" name="id" value="<?= $id ?>">

            <!-- Checkbox konfirmasi tambahan -->
            <label class="checkbox-confirm">
                <input type="checkbox" id="yakin" required>
                <span>Saya mengerti bahwa tindakan ini tidak dapat dibatalkan dan ingin menghapus menu ini secara permanen.</span>
            </label>

            <div class="form-actions">
                <a href="index.php" class="btn btn-ghost btn-lg"><i class="fas fa-arrow-left"></i> Batal, Kembali</a>
                <a href="edit.php?id=<?= $id ?>" class="btn btn-secondary"><i class="fas fa-pen"></i> Edit Saja</a>
                <button type="submit" class="btn btn-danger btn-lg" id="btnHapus" disabled>
                    <i class="fas fa-trash-can"></i> Ya, Hapus Sekarang
                </button>
            </div>
        </form>
    </div>

    <!-- Kartu info tambahan -->
    <div class="tip-card">
        <i class="fas fa-lightbulb" style="color:var(--gold);font-size:18px"></i>
        <div>
            <strong>Tip:</strong> Jika menu ini hanya sementara tidak tersedia, Anda bisa mengubah statusnya menjadi
            <strong>"Habis"</strong> di halaman <a href="edit.php?id=<?= $id ?>" class="link-gold">Edit Menu</a>
            tanpa perlu menghapusnya.
        </div>
    </div>

</div>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <span class="footer-logo">S</span>
            <div>
                <div class="footer-name">Saveur Restaurant</div>
                <div class="footer-copy">© <?= date('Y') ?> Sistem Manajemen Menu</div>
            </div>
        </div>
    </div>
</footer>

<script src="js/script.js"></script>
<script>
// Enable tombol hapus hanya setelah checkbox dicentang
document.getElementById('yakin').addEventListener('change', function() {
    document.getElementById('btnHapus').disabled = !this.checked;
});
</script>
</body>
</html>
