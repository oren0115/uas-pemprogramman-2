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

$judul_halaman = "Edit Barang";
$halaman_aktif = "index";
$errors = [];

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id"] ?? 0);
}

if ($id <= 0) {
    set_pesan("ID barang tidak valid.", "error");
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM barang WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$barang = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if (!$barang) {
    set_pesan("Data barang tidak ditemukan.", "error");
    header("Location: index.php");
    exit;
}

$kode_barang = $barang["kode_barang"];
$nama_barang = $barang["nama_barang"];
$harga = $barang["harga"];
$stok = $barang["stok"];
$status = $barang["status"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kode_barang = strtoupper(bersihkan($_POST["kode_barang"] ?? ""));
    $nama_barang = bersihkan($_POST["nama_barang"] ?? "");
    $harga = bersihkan($_POST["harga"] ?? "");
    $stok = bersihkan($_POST["stok"] ?? "");
    $status = bersihkan($_POST["status"] ?? "aktif");

    if ($kode_barang === "" || !preg_match("/^[A-Z0-9]{3,20}$/", $kode_barang)) {
        $errors[] = "Kode barang wajib diisi, 3-20 karakter, hanya huruf dan angka.";
    }
    if ($nama_barang === "" || strlen($nama_barang) < 3) {
        $errors[] = "Nama barang wajib diisi minimal 3 karakter.";
    }
    if (!is_numeric($harga) || (float) $harga <= 0) {
        $errors[] = "Harga harus berupa angka lebih dari 0.";
    }
    if (!ctype_digit((string) $stok) || (int) $stok < 0) {
        $errors[] = "Stok harus berupa bilangan bulat 0 atau lebih.";
    }
    if ($status !== "aktif" && $status !== "tidak aktif") {
        $errors[] = "Status barang tidak valid.";
    }

    if (!$errors) {
        $cek = mysqli_prepare($koneksi, "SELECT id FROM barang WHERE kode_barang = ? AND id != ?");
        mysqli_stmt_bind_param($cek, "si", $kode_barang, $id);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);
        if (mysqli_stmt_num_rows($cek) > 0) {
            $errors[] = "Kode barang sudah digunakan oleh data lain.";
        }
        mysqli_stmt_close($cek);
    }

    if (!$errors) {
        $harga_num = (float) $harga;
        $stok_num = (int) $stok;
        $update = mysqli_prepare(
            $koneksi,
            "UPDATE barang SET kode_barang = ?, nama_barang = ?, harga = ?, stok = ?, status = ? WHERE id = ?"
        );
        mysqli_stmt_bind_param($update, "ssdisi", $kode_barang, $nama_barang, $harga_num, $stok_num, $status, $id);

        if (mysqli_stmt_execute($update)) {
            set_pesan("Data barang berhasil diubah.");
            header("Location: index.php");
            exit;
        }

        $errors[] = "Data gagal diubah: " . mysqli_error($koneksi);
        mysqli_stmt_close($update);
    }
}

require "header.php";
?>
<section class="panel form-panel">
    <p class="panel-lead">Ubah data barang, lalu simpan. Perubahan akan memperbarui record di tabel <code>barang</code>.</p>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form id="formBarang" class="form-grid" method="post" action="edit.php?id=<?php echo $id; ?>" novalidate>
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <div class="field">
            <label for="kode_barang">Kode Barang</label>
            <input type="text" id="kode_barang" name="kode_barang" maxlength="20" value="<?php echo htmlspecialchars($kode_barang); ?>" required>
        </div>
        <div class="field">
            <label for="nama_barang">Nama Barang</label>
            <input type="text" id="nama_barang" name="nama_barang" maxlength="100" value="<?php echo htmlspecialchars($nama_barang); ?>" required>
        </div>
        <div class="field">
            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" min="1" step="1" value="<?php echo htmlspecialchars((string) (int) $harga); ?>" required>
        </div>
        <div class="field">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" min="0" step="1" value="<?php echo htmlspecialchars((string) (int) $stok); ?>" required>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="aktif" <?php echo $status === "aktif" ? "selected" : ""; ?>>Aktif</option>
                <option value="tidak aktif" <?php echo $status === "tidak aktif" ? "selected" : ""; ?>>Tidak aktif</option>
            </select>
        </div>
        <div class="form-aksi">
            <button class="btn btn-primer" type="submit">Simpan Perubahan</button>
            <a class="btn btn-ghost" href="index.php">Batal</a>
        </div>
    </form>
</section>
<?php require "footer.php"; ?>
