<?php
/*
========================================
Nama file : Kelas_UAS_07TPLE007_Nyoman_Astika.php
Nama mahasiswa: NYOMAN ASTIKA
Tanggal uas : 19 Desember 2026
Kelas : 07TPLE007
========================================
*/
if (!isset($judul_halaman)) {
    $judul_halaman = "Data Barang";
}
$halaman_aktif = $halaman_aktif ?? "index";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($judul_halaman); ?> | GudangKita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-mark">GK</span>
                <div>
                    <strong>GudangKita</strong>
                    <small>Inventori Barang</small>
                </div>
            </div>
            <nav class="menu">
                <a class="<?php echo $halaman_aktif === 'index' ? 'aktif' : ''; ?>" href="index.php">Daftar Barang</a>
                <a class="<?php echo $halaman_aktif === 'tambah' ? 'aktif' : ''; ?>" href="tambah.php">Tambah Barang</a>
            </nav>
            <div class="sidebar-note">
                <p>UAS Pemrograman Web 2</p>
                <p>19 Desember 2026</p>
            </div>
        </aside>
        <main class="konten">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Aplikasi Data Barang</p>
                    <h1><?php echo htmlspecialchars($judul_halaman); ?></h1>
                </div>
                <a class="btn btn-primer" href="tambah.php">+ Barang Baru</a>
            </header>
            <?php tampil_pesan(); ?>
