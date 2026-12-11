<?php
session_start();
require_once "config/koneksi.php";

if (!isset($_SESSION["login"]) || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$kode = strtoupper(trim($_POST["kode"] ?? ""));
$nama_menu = trim($_POST["nama_menu"] ?? "");
$harga = filter_var($_POST["harga"] ?? "", FILTER_VALIDATE_INT);

// Validasi input
if ($kode === "" || $nama_menu === "") {
    header("Location: tambah.php?error=" . urlencode("Kode dan nama menu wajib diisi."));
    exit;
}
if ($harga === false || $harga <= 0) {
    header("Location: tambah.php?error=" . urlencode("Harga harus berupa angka lebih dari 0."));
    exit;
}

// Cek kode duplikat
$cek = mysqli_prepare($koneksi, "SELECT id FROM menu_makanan WHERE kode = ?");
mysqli_stmt_bind_param($cek, "s", $kode);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    mysqli_stmt_close($cek);
    header("Location: tambah.php?error=" . urlencode("Kode menu sudah digunakan."));
    exit;
}
mysqli_stmt_close($cek);

$stmt = mysqli_prepare($koneksi, "INSERT INTO menu_makanan (kode, nama_menu, harga) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssi", $kode, $nama_menu, $harga);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: index.php?pesan=" . urlencode("Data menu berhasil ditambahkan."));
    exit;
} else {
    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    header("Location: tambah.php?error=" . urlencode("Gagal menyimpan data: " . $err));
    exit;
}
?>