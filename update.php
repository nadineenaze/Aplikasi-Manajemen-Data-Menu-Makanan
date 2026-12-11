<?php
session_start();
require_once "config/koneksi.php";

if (!isset($_SESSION["login"]) || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
$kode = strtoupper(trim($_POST["kode"] ?? ""));
$nama_menu = trim($_POST["nama_menu"] ?? "");
$harga = filter_var($_POST["harga"] ?? "", FILTER_VALIDATE_INT);

if ($id === false || $id <= 0) {
    header("Location: index.php");
    exit;
}

if ($kode === "" || $nama_menu === "") {
    header("Location: edit.php?id=$id&error=" . urlencode("Kode dan nama menu wajib diisi."));
    exit;
}
if ($harga === false || $harga <= 0) {
    header("Location: edit.php?id=$id&error=" . urlencode("Harga harus berupa angka lebih dari 0."));
    exit;
}

// Cek kode duplikat pada record lain
$cek = mysqli_prepare($koneksi, "SELECT id FROM menu_makanan WHERE kode = ? AND id != ?");
mysqli_stmt_bind_param($cek, "si", $kode, $id);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    mysqli_stmt_close($cek);
    header("Location: edit.php?id=$id&error=" . urlencode("Kode menu sudah digunakan data lain."));
    exit;
}
mysqli_stmt_close($cek);

$stmt = mysqli_prepare($koneksi, "UPDATE menu_makanan SET kode = ?, nama_menu = ?, harga = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "ssii", $kode, $nama_menu, $harga, $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: index.php?pesan=" . urlencode("Data menu berhasil diperbarui."));
    exit;
} else {
    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    header("Location: edit.php?id=$id&error=" . urlencode("Gagal mengupdate data: " . $err));
    exit;
}
?>