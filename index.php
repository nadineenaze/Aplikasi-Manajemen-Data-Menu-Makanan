<?php
session_start();
require_once "config/koneksi.php";

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM menu_makanan ORDER BY id DESC");
$total_menu = mysqli_num_rows($query);
$pesan = $_GET["pesan"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Manajemen Data Menu Makanan</title>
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

            <a href="index.php" class="nav-link active">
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
                <h1>Dashboard Menu Makanan</h1>
                <span class="user-badge">Halo, <?= htmlspecialchars($_SESSION["username"] ?? "Admin") ?></span>
            </header>

            <?php if (!empty($pesan)): ?>
                <div class="alert-success"><?= htmlspecialchars($pesan) ?></div>
            <?php endif; ?>

            <section class="stats-grid">
                <div class="stat-card">
                    <div class="label">Total Menu</div>
                    <div class="value"><?= isset($total_menu) ? (int)$total_menu : 0 ?></div>
                </div>
                <div class="stat-card green">
                    <div class="label">Status Sistem</div>
                    <div class="value">Aktif</div>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2>Daftar Menu Makanan</h2>
                    <a href="tambah.php" class="btn btn-primary">+ Tambah Menu</a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Menu</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($query) && mysqli_num_rows($query) > 0): ?>
                                <?php $no = 1; ?>
                                <?php while ($row = mysqli_fetch_assoc($query)): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($row["kode"]) ?></td>
                                        <td><?= htmlspecialchars($row["nama_menu"]) ?></td>
                                        <td>Rp <?= number_format((int)$row["harga"], 0, ",", ".") ?></td>
                                        <td>
                                            <a href="edit.php?id=<?= (int)$row["id"] ?>" class="btn btn-edit">Edit</a>
                                            <a href="hapus.php?id=<?= (int)$row["id"] ?>" class="btn btn-delete" onclick="return confirm('Hapus menu ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">Belum ada data menu makanan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>