<?php
// ============================================================
//  edit.php — Edit Menu
//  Saveur Restaurant Management System
// ============================================================

require_once 'connection.php';
session_start();

$db = getDB();

// ── Ambil ID ──────────────────────────────────────────────
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    setFlash('error', 'ID menu tidak valid.');
    redirect('index.php');
}

// ── Ambil data dari DB ────────────────────────────────────
$stmt = $db->prepare("SELECT * FROM menu WHERE id = ?");
$stmt->execute([$id]);
$menu = $stmt->fetch();

if (!$menu) {
    setFlash('error', 'Menu tidak ditemukan.');
    redirect('index.php');
}

$errors = [];
$old    = $menu; // isi form dengan data saat ini

// ── Proses Form POST ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama']      ?? '');
    $kategori  = trim($_POST['kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga     = $_POST['harga']          ?? '';
    $stok      = $_POST['stok']           ?? '';
    $status    = $_POST['status']         ?? 'tersedia';

    $old = compact('nama', 'kategori', 'deskripsi', 'harga', 'stok', 'status');

    // Validasi
    if (empty($nama))        $errors['nama']     = 'Nama menu wajib diisi.';
    if (strlen($nama) > 150) $errors['nama']     = 'Nama menu maksimal 150 karakter.';
    if (empty($kategori))    $errors['kategori'] = 'Kategori wajib dipilih.';
    if (!in_array($kategori, daftarKategori())) $errors['kategori'] = 'Kategori tidak valid.';
    if (!is_numeric($harga) || (float)$harga < 0) $errors['harga'] = 'Harga harus berupa angka positif.';
    if (!is_numeric($stok)  || (int)$stok   < 0) $errors['stok']  = 'Stok harus berupa angka positif.';
    if (!in_array($status, ['tersedia', 'habis'])) $errors['status'] = 'Status tidak valid.';

    if (empty($errors)) {
        $stmt = $db->prepare("
            UPDATE menu
            SET nama = ?, kategori = ?, deskripsi = ?, harga = ?, stok = ?, status = ?
            WHERE id = ?
        ");
        $stmt->execute([
            bersihkan($nama),
            bersihkan($kategori),
            bersihkan($deskripsi),
            (float)$harga,
            (int)$stok,
            $status,
            $id,
        ]);

        setFlash('success', 'Menu "' . bersihkan($nama) . '" berhasil diperbarui!');
        redirect('index.php');
    }
}

$kategori_list = daftarKategori();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu: <?= htmlspecialchars($menu['nama']) ?> — Saveur Restaurant</title>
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

<div class="container" style="max-width:760px">

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
        <span class="bc-sep"><i class="fas fa-chevron-right"></i></span>
        <span>Edit Menu</span>
        <span class="bc-sep"><i class="fas fa-chevron-right"></i></span>
        <span><?= htmlspecialchars($menu['nama']) ?></span>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <div class="form-card-icon" style="background:rgba(96,165,250,.15);color:#60a5fa">
                <i class="fas fa-pen"></i>
            </div>
            <div>
                <h1 class="form-card-title">Edit Menu</h1>
                <p class="form-card-sub">Perbarui informasi menu "<strong><?= htmlspecialchars($menu['nama']) ?></strong>"</p>
            </div>
        </div>

        <!-- Info data saat ini -->
        <div class="info-card">
            <div class="info-icon"><?= strtoupper(substr($menu['nama'], 0, 1)) ?></div>
            <div class="info-body">
                <div class="info-label">Data Saat Ini</div>
                <div class="info-name"><?= htmlspecialchars($menu['nama']) ?></div>
                <div class="info-meta">
                    <?= htmlspecialchars($menu['kategori']) ?> &bull;
                    <?= formatHarga($menu['harga']) ?> &bull;
                    Stok: <?= $menu['stok'] ?> &bull;
                    <?= badgeStatus($menu['status']) ?>
                </div>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <strong>Terdapat <?= count($errors) ?> kesalahan:</strong>
                <ul style="margin:6px 0 0 16px">
                    <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <form method="POST" action="edit.php?id=<?= $id ?>" class="form" novalidate>

            <!-- Nama & Kategori -->
            <div class="form-row">
                <div class="form-group <?= isset($errors['nama']) ? 'has-error' : '' ?>">
                    <label class="form-label" for="nama">
                        <i class="fas fa-utensils"></i> Nama Menu <span class="req">*</span>
                    </label>
                    <input type="text" id="nama" name="nama" class="form-input"
                        placeholder="contoh: Grilled Salmon Premium"
                        value="<?= htmlspecialchars($old['nama'] ?? '') ?>"
                        maxlength="150" required autofocus>
                    <?php if (isset($errors['nama'])): ?>
                    <span class="form-error"><i class="fas fa-exclamation-circle"></i> <?= $errors['nama'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group <?= isset($errors['kategori']) ? 'has-error' : '' ?>">
                    <label class="form-label" for="kategori">
                        <i class="fas fa-tags"></i> Kategori <span class="req">*</span>
                    </label>
                    <select id="kategori" name="kategori" class="form-input" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori_list as $k): ?>
                        <option value="<?= $k ?>" <?= ($old['kategori'] ?? '') === $k ? 'selected' : '' ?>>
                            <?= htmlspecialchars($k) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['kategori'])): ?>
                    <span class="form-error"><i class="fas fa-exclamation-circle"></i> <?= $errors['kategori'] ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="form-group">
                <label class="form-label" for="deskripsi">
                    <i class="fas fa-align-left"></i> Deskripsi
                </label>
                <textarea id="deskripsi" name="deskripsi" class="form-input form-textarea" rows="3"
                    placeholder="Deskripsi menu yang menggugah selera..."><?= htmlspecialchars($old['deskripsi'] ?? '') ?></textarea>
            </div>

            <!-- Harga, Stok, Status -->
            <div class="form-row form-row-3">
                <div class="form-group <?= isset($errors['harga']) ? 'has-error' : '' ?>">
                    <label class="form-label" for="harga">
                        <i class="fas fa-money-bill-wave"></i> Harga <span class="req">*</span>
                    </label>
                    <div class="input-addon-wrap">
                        <span class="input-addon">Rp</span>
                        <input type="number" id="harga" name="harga" class="form-input addon-input"
                            placeholder="0" min="0" step="500"
                            value="<?= htmlspecialchars($old['harga'] ?? '') ?>" required>
                    </div>
                    <?php if (isset($errors['harga'])): ?>
                    <span class="form-error"><i class="fas fa-exclamation-circle"></i> <?= $errors['harga'] ?></span>
                    <?php endif; ?>
                    <span class="form-hint" id="harga-preview"></span>
                </div>

                <div class="form-group <?= isset($errors['stok']) ? 'has-error' : '' ?>">
                    <label class="form-label" for="stok">
                        <i class="fas fa-boxes-stacked"></i> Stok <span class="req">*</span>
                    </label>
                    <input type="number" id="stok" name="stok" class="form-input"
                        placeholder="0" min="0"
                        value="<?= htmlspecialchars($old['stok'] ?? '') ?>" required>
                    <?php if (isset($errors['stok'])): ?>
                    <span class="form-error"><i class="fas fa-exclamation-circle"></i> <?= $errors['stok'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">
                        <i class="fas fa-toggle-on"></i> Status
                    </label>
                    <select id="status" name="status" class="form-input">
                        <option value="tersedia" <?= ($old['status'] ?? '') === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="habis"    <?= ($old['status'] ?? '') === 'habis'    ? 'selected' : '' ?>>Habis</option>
                    </select>
                </div>
            </div>

            <!-- Preview -->
            <div class="preview-section">
                <div class="preview-label"><i class="fas fa-eye"></i> Preview Tampilan</div>
                <div class="preview-card">
                    <div class="preview-icon" id="prevIcon"><?= strtoupper(substr($old['nama'] ?? 'M', 0, 1)) ?></div>
                    <div class="preview-body">
                        <div class="preview-kat"   id="prevKat"><?= htmlspecialchars($old['kategori'] ?? '—') ?></div>
                        <div class="preview-nama"  id="prevNama"><?= htmlspecialchars($old['nama'] ?? 'Nama Menu') ?></div>
                        <div class="preview-desc"  id="prevDesc"><?= htmlspecialchars(substr($old['deskripsi'] ?? '', 0, 80)) ?></div>
                        <div class="preview-harga" id="prevHarga"><?= formatHarga((float)($old['harga'] ?? 0)) ?></div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="form-actions">
                <a href="index.php" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Batal</a>
                <button type="submit" class="btn btn-primary" style="background:linear-gradient(135deg,#3b82f6,#60a5fa)">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>

        </form>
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
        <div class="footer-links">
            <a href="index.php">Dashboard</a>
            <a href="tambah.php">Tambah Menu</a>
        </div>
    </div>
</footer>

<script src="js/script.js"></script>
<script>
const elNama  = document.getElementById('nama');
const elKat   = document.getElementById('kategori');
const elDesc  = document.getElementById('deskripsi');
const elHarga = document.getElementById('harga');

function updatePreview() {
    const nama = elNama.value || 'Nama Menu';
    document.getElementById('prevIcon').textContent  = nama.charAt(0).toUpperCase();
    document.getElementById('prevNama').textContent  = nama;
    document.getElementById('prevKat').textContent   = elKat.value  || '—';
    document.getElementById('prevDesc').textContent  = elDesc.value || 'Deskripsi menu...';
    const h = parseFloat(elHarga.value) || 0;
    document.getElementById('prevHarga').textContent = 'Rp ' + h.toLocaleString('id-ID');
}

elNama.addEventListener('input',  updatePreview);
elKat.addEventListener('change',  updatePreview);
elDesc.addEventListener('input',  updatePreview);
elHarga.addEventListener('input', function() {
    updatePreview();
    const h = parseFloat(this.value) || 0;
    document.getElementById('harga-preview').textContent = h > 0 ? '= Rp ' + h.toLocaleString('id-ID') : '';
});
</script>
</body>
</html>
