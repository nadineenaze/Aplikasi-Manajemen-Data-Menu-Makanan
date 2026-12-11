<?php
session_start();
require_once "config/koneksi.php";

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
if ($id === false || $id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM menu_makanan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    header("Location: index.php?pesan=" . urlencode("Data tidak ditemukan."));
    exit;
}

$error = $_GET["error"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Manajemen Data Menu Makanan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="app-layout">
        <aside class="sidebar">
            <div class="sidebar-profile">
                <img src="assets/img/profile.jpg" alt="Foto Profil" class="profile-avatar">
                <div class="profile-info">
                    <div class="profile-name"><?= htmlspecialchars($_SESSION["username"] ?? "Admin") ?></div>
                    <div class="profile-role">Pengelola Menu</div>
                </div>
            </div>

            <div class="sidebar-brand">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path>
                    <path d="M7 2v20"></path>
                    <path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"></path>
                </svg>
                <span>Menu Makanan</span>
            </div>

            <a href="index.php" class="nav-link">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                </svg>
                <span>Dashboard & Data Menu</span>
            </a>

            <a href="tambah.php" class="nav-link">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <line x1="12" y1="8" x2="12" y2="16"></line>
                    <line x1="8" y1="12" x2="16" y2="12"></line>
                </svg>
                <span>Tambah Menu</span>
            </a>

            <a href="logout.php" class="nav-link nav-logout" onclick="return confirm('Yakin ingin logout?')">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                <span>Logout</span>
            </a>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <h1>Edit Menu Makanan</h1>
                <span class="user-badge">Halo, <?= htmlspecialchars($_SESSION["username"] ?? "Admin") ?></span>
            </header>

            <section class="card">
                <div class="card-header">
                    <h2>Form Edit Menu</h2>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="update.php">
                    <input type="hidden" name="id" value="<?= (int)($data["id"] ?? 0) ?>">

                    <div class="form-group">
                        <label for="kode">Kode Menu</label>
                        <input type="text" id="kode" name="kode" value="<?= htmlspecialchars($data["kode"] ?? "") ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="nama_menu">Nama Menu</label>
                        <input type="text" id="nama_menu" name="nama_menu" value="<?= htmlspecialchars($data["nama_menu"] ?? "") ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga (Rp)</label>
                        <input type="number" id="harga" name="harga" min="0" value="<?= htmlspecialchars($data["harga"] ?? "") ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Menu</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </form>
            </section>
        </main>
    </div>
</body>
</html>