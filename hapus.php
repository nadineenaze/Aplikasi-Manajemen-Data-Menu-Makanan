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

$stmt = mysqli_prepare($koneksi, "DELETE FROM menu_makanan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: index.php?pesan=" . urlencode("Data menu berhasil dihapus."));
    exit;
} else {
    mysqli_stmt_close($stmt);
    header("Location: index.php?pesan=" . urlencode("Gagal menghapus data."));
    exit;
}
?>