<?php
/*
========================================
Nama file : Kelas_UAS_07TPLE007_Nyoman_Astika.php
Nama mahasiswa: NYOMAN ASTIKA
Tanggal uas : 19 Desember 2026
Kelas : 07TPLE007
========================================
*/
// Koneksi database

$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_barang_uas";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function set_pesan($teks, $tipe = "sukses")
{
    $_SESSION["pesan"]      = $teks;
    $_SESSION["tipe_pesan"] = $tipe;
}

function tampil_pesan()
{
    if (empty($_SESSION["pesan"])) {
        return;
    }

    $tipe  = $_SESSION["tipe_pesan"] ?? "sukses";
    $teks  = $_SESSION["pesan"];
    $kelas = $tipe === "error" ? "alert alert-error" : "alert alert-sukses";

    echo '<div class="' . $kelas . '" role="alert">' . htmlspecialchars($teks) . "</div>";

    unset($_SESSION["pesan"], $_SESSION["tipe_pesan"]);
}

function format_rupiah($angka)
{
    return "Rp " . number_format((float) $angka, 0, ",", ".");
}

function bersihkan($data)
{
    return trim($data);
}
