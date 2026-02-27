<?php
// ============================================================
//  index.php — Halaman Utama & Daftar Menu
//  Saveur Restaurant Management System
// ============================================================

// Set error reporting untuk menghilangkan warning deprecated
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0); // Matikan display error di production

require_once 'connection.php';
session_start();

$db    = getDB();
$flash = getFlash();

// ── Filter & Search (PERBAIKAN) ───────────────────────────
$kategori_filter = isset($_GET['kat']) ? $_GET['kat'] : '';
$search          = isset($_GET['cari']) ? $_GET['cari'] : '';
$status_filter   = isset($_GET['sts']) ? $_GET['sts'] : '';

$sql    = "SELECT * FROM menu WHERE 1=1";
$params = [];

if (!empty($kategori_filter)) {
    $sql .= " AND kategori = ?";
    $params[] = $kategori_filter;
}
if (!empty($search)) {
    $sql .= " AND (nama LIKE ? OR deskripsi LIKE ? OR kategori LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}
if (!empty($status_filter)) {
    $sql .= " AND status = ?";
    $params[] = $status_filter;
}

$sql .= " ORDER BY kategori ASC, nama ASC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$menu_list = $stmt->fetchAll();

// ── Statistik ─────────────────────────────────────────────
$total_menu    = $db->query("SELECT COUNT(*) FROM menu")->fetchColumn();
$total_tersedia= $db->query("SELECT COUNT(*) FROM menu WHERE status='tersedia'")->fetchColumn();
$total_habis   = $db->query("SELECT COUNT(*) FROM menu WHERE status='habis'")->fetchColumn();
$total_stok    = $db->query("SELECT SUM(stok) FROM menu")->fetchColumn();
$kategori_list = daftarKategori();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saveur Restaurant — Kelola Menu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Sembunyikan error notice */
        .notice-deprecated { display: none; }
    </style>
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
        <a href="index.php" class="nav-link active"><i class="fas fa-home"></i> Dashboard</a>
        <a href="tambah.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Menu</a>
    </div>
    <button class="nav-mob" onclick="toggleNav()"><i class="fas fa-bars"></i></button>
</nav>

<!-- ══ FLASH MESSAGE ════════════════════════════════════════ -->
<?php if ($flash): ?>
<div class="flash flash-<?= $flash['tipe'] ?>" id="flashMsg">
    <i class="fas fa-<?= $flash['tipe'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
    <span><?= htmlspecialchars($flash['pesan']) ?></span>
    <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
</div>
<?php endif; ?>

<!-- ══ HERO ═════════════════════════════════════════════════ -->
<div class="hero">
    <div class="hero-content">
        <h1 class="hero-title">Kelola Menu<br><em>Kasir Restoran Anda</em></h1>
        <p class="hero-desc">Sistem manajemen menu lengkap Berbasis Web</p>
    </div>
    <div class="hero-deco"></div>
</div>

<div class="container">

    <!-- ══ STATISTIK ════════════════════════════════════════ -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon gold"><i class="fas fa-utensils"></i></div>
            <div class="stat-info">
                <div class="stat-val"><?= $total_menu ?></div>
                <div class="stat-lbl">Total Menu</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <div class="stat-val"><?= $total_tersedia ?></div>
                <div class="stat-lbl">Tersedia</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-times-circle"></i></div>
            <div class="stat-info">
                <div class="stat-val"><?= $total_habis ?></div>
                <div class="stat-lbl">Habis</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-boxes-stacked"></i></div>
            <div class="stat-info">
                <div class="stat-val"><?= number_format($total_stok) ?></div>
                <div class="stat-lbl">Total Stok</div>
            </div>
        </div>
    </div>

    <!-- ══ FILTER BAR ════════════════════════════════════════ -->
    <div class="section-header">
        <div>
            <h2 class="section-title">Daftar Menu</h2>
            <p class="section-sub"><?= count($menu_list) ?> item ditemukan</p>
        </div>
        <a href="tambah.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Menu</a>
    </div>

    <form method="GET" action="index.php" class="filter-bar">
        <!-- Search -->
        <div class="search-wrap">
            <i class="fas fa-search"></i>
            <input type="text" name="cari" class="search-input" placeholder="Cari nama menu..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <!-- Kategori -->
        <select name="kat" class="filter-select">
            <option value="">Semua Kategori</option>
            <?php foreach ($kategori_list as $k): ?>
            <option value="<?= $k ?>" <?= $kategori_filter === $k ? 'selected' : '' ?>><?= $k ?></option>
            <?php endforeach; ?>
        </select>
        <!-- Status -->
        <select name="sts" class="filter-select">
            <option value="">Semua Status</option>
            <option value="tersedia" <?= $status_filter === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
            <option value="habis"    <?= $status_filter === 'habis'    ? 'selected' : '' ?>>Habis</option>
        </select>
        <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Filter</button>
        <?php if ($search || $kategori_filter || $status_filter): ?>
        <a href="index.php" class="btn btn-ghost"><i class="fas fa-times"></i> Reset</a>
        <?php endif; ?>
    </form>

    <!-- ══ TABEL MENU ════════════════════════════════════════ -->
    <?php if (empty($menu_list)): ?>
    <div class="empty-state">
        <div class="empty-icon">🍽️</div>
        <h3>Tidak Ada Menu Ditemukan</h3>
        <p>Coba ubah filter atau <a href="tambah.php" class="link-gold">tambahkan menu baru</a></p>
    </div>
    <?php else: ?>

    <div class="table-wrap">
        <table class="tbl">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($menu_list as $i => $item): ?>
                <tr class="tbl-row">
                    <td class="td-no"><?= $i + 1 ?></td>
                    <td class="td-menu">
                        <div class="menu-icon"><?= strtoupper(substr($item['nama'], 0, 1)) ?></div>
                        <div class="menu-info">
                            <div class="menu-nama"><?= htmlspecialchars($item['nama']) ?></div>
                            <div class="menu-desc"><?= htmlspecialchars(substr($item['deskripsi'] ?? '', 0, 65)) ?><?= strlen($item['deskripsi'] ?? '') > 65 ? '…' : '' ?></div>
                        </div>
                    </td>
                    <td>
                        <span class="kat-badge"><?= htmlspecialchars($item['kategori']) ?></span>
                    </td>
                    <td class="td-harga"><?= formatHarga($item['harga']) ?></td>
                    <td class="td-stok <?= $item['stok'] <= 5 ? 'stok-low' : '' ?>">
                        <?= $item['stok'] ?> <?= $item['stok'] <= 5 && $item['stok'] > 0 ? '<span class="stok-warn">⚠️</span>' : '' ?>
                        <?= $item['stok'] == 0 ? '<span class="stok-zero">Kosong</span>' : '' ?>
                    </td>
                    <td><?= badgeStatus($item['status']) ?></td>
                    <td class="td-aksi">
                        <a href="edit.php?id=<?= $item['id'] ?>" class="btn-aksi btn-edit" title="Edit">
                            <i class="fas fa-pen"></i> Edit
                        </a>
                        <a href="hapus.php?id=<?= $item['id'] ?>" class="btn-aksi btn-hapus"
                           title="Hapus"
                           onclick="return konfirmasiHapus('<?= htmlspecialchars(addslashes($item['nama'])) ?>')">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer info -->
    <div class="tbl-footer">
        Menampilkan <strong><?= count($menu_list) ?></strong> dari <strong><?= $total_menu ?></strong> total menu
    </div>

    <?php endif; ?>

</div><!-- /container -->

<!-- ══ FOOTER ════════════════════════════════════════════════ -->
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <span class="footer-logo">S</span>
            <div>
                <div class="footer-name">Saveur Restaurant</div>
                <div class="footer-copy">© <?= date('Y') ?> Sistem Manajemen Menu</div>
            </div>
        </div>
        <div class="footer-links">
            <a href="index.php">Dashboard</a>
            <a href="tambah.php">Tambah Menu</a>
        </div>
    </div>
</footer>

<script src="js/script.js"></script>
</body>
</html>