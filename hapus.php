<?php
/*
========================================
Nama file : Kelas_UAS_07TPLE007_Nyoman_Astika.php
Nama mahasiswa: NYOMAN ASTIKA
Tanggal uas : 19 Desember 2026
Kelas : 07TPLE007
========================================
*/
require_once "koneksi.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id <= 0) {
    set_pesan("ID barang tidak valid, data tidak dihapus.", "error");
    header("Location: index.php");
    exit;
}

$cek = mysqli_prepare($koneksi, "SELECT nama_barang FROM barang WHERE id = ?");
mysqli_stmt_bind_param($cek, "i", $id);
mysqli_stmt_execute($cek);
$hasil = mysqli_stmt_get_result($cek);
$barang = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($cek);

if (!$barang) {
    set_pesan("Data barang tidak ditemukan.", "error");
    header("Location: index.php");
    exit;
}

$hapus = mysqli_prepare($koneksi, "DELETE FROM barang WHERE id = ?");
mysqli_stmt_bind_param($hapus, "i", $id);

if (mysqli_stmt_execute($hapus) && mysqli_stmt_affected_rows($hapus) > 0) {
    set_pesan("Barang \"" . $barang["nama_barang"] . "\" berhasil dihapus.");
} else {
    set_pesan("Data gagal dihapus.", "error");
}

mysqli_stmt_close($hapus);
header("Location: index.php");
exit;
