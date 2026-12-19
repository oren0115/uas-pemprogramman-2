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

$judul_halaman = "Daftar Barang";
$halaman_aktif = "index";

$keyword = bersihkan($_GET["q"] ?? "");
$filter_status = bersihkan($_GET["status"] ?? "");
$urut = bersihkan($_GET["urut"] ?? "nama_barang");

$kolom_urut_valid = ["nama_barang", "harga", "stok", "kode_barang"];
if (!in_array($urut, $kolom_urut_valid, true)) {
    $urut = "nama_barang";
}

$sql = "SELECT id, kode_barang, nama_barang, harga, stok, status, (harga * stok) AS nilai_stok
        FROM barang
        WHERE 1=1";
$types = "";
$params = [];

if ($keyword !== "") {
    $sql .= " AND (nama_barang LIKE ? OR kode_barang LIKE ?)";
    $cari = "%" . $keyword . "%";
    $types .= "ss";
    $params[] = $cari;
    $params[] = $cari;
}

if ($filter_status === "aktif" || $filter_status === "tidak aktif") {
    $sql .= " AND status = ?";
    $types .= "s";
    $params[] = $filter_status;
}

$sql .= " ORDER BY {$urut} ASC";

$stmt = mysqli_prepare($koneksi, $sql);
if ($types !== "") {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$data_barang = [];
$total_stok = 0;
$total_nilai = 0;
$jumlah_aktif = 0;

while ($baris = mysqli_fetch_assoc($hasil)) {
    $data_barang[] = $baris;
    $total_stok += (int) $baris["stok"];
    $total_nilai += (float) $baris["nilai_stok"];
    if ($baris["status"] === "aktif") {
        $jumlah_aktif++;
    }
}

$jumlah_barang = count($data_barang);

require "header.php";
?>
<section class="stat-grid">
    <article class="stat-card">
        <span>Jumlah Data</span>
        <strong><?php echo $jumlah_barang; ?></strong>
        <small>barang ditampilkan</small>
    </article>
    <article class="stat-card">
        <span>Barang Aktif</span>
        <strong><?php echo $jumlah_aktif; ?></strong>
        <small>siap digunakan</small>
    </article>
    <article class="stat-card">
        <span>Total Stok</span>
        <strong><?php echo number_format($total_stok, 0, ",", "."); ?></strong>
        <small>unit di gudang</small>
    </article>
    <article class="stat-card accent">
        <span>Total Nilai Persediaan</span>
        <strong><?php echo format_rupiah($total_nilai); ?></strong>
        <small>harga &times; stok</small>
    </article>
</section>

<section class="panel">
    <form class="filter-bar" method="get" action="index.php">
        <div class="field grow">
            <label for="q">Cari nama / kode</label>
            <input type="text" id="q" name="q" value="<?php echo htmlspecialchars($keyword); ?>" placeholder="Contoh: pulpen atau BRG002">
        </div>
        <div class="field">
            <label for="status">Filter status</label>
            <select id="status" name="status">
                <option value="">Semua status</option>
                <option value="aktif" <?php echo $filter_status === "aktif" ? "selected" : ""; ?>>Aktif</option>
                <option value="tidak aktif" <?php echo $filter_status === "tidak aktif" ? "selected" : ""; ?>>Tidak aktif</option>
            </select>
        </div>
        <div class="field">
            <label for="urut">Urutkan</label>
            <select id="urut" name="urut">
                <option value="nama_barang" <?php echo $urut === "nama_barang" ? "selected" : ""; ?>>Nama barang</option>
                <option value="kode_barang" <?php echo $urut === "kode_barang" ? "selected" : ""; ?>>Kode barang</option>
                <option value="harga" <?php echo $urut === "harga" ? "selected" : ""; ?>>Harga</option>
                <option value="stok" <?php echo $urut === "stok" ? "selected" : ""; ?>>Stok</option>
            </select>
        </div>
        <button class="btn btn-gelap" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="index.php">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="tabel-barang">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Nilai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($jumlah_barang === 0): ?>
                <tr>
                    <td colspan="8" class="kosong">Data barang tidak ditemukan.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($data_barang as $i => $barang): ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><code><?php echo htmlspecialchars($barang["kode_barang"]); ?></code></td>
                        <td><?php echo htmlspecialchars($barang["nama_barang"]); ?></td>
                        <td><?php echo format_rupiah($barang["harga"]); ?></td>
                        <td><?php echo (int) $barang["stok"]; ?></td>
                        <td><?php echo format_rupiah($barang["nilai_stok"]); ?></td>
                        <td>
                            <span class="badge <?php echo $barang["status"] === "aktif" ? "badge-ok" : "badge-off"; ?>">
                                <?php echo htmlspecialchars($barang["status"]); ?>
                            </span>
                        </td>
                        <td class="aksi">
                            <a class="tautan-edit" href="edit.php?id=<?php echo (int) $barang["id"]; ?>">Edit</a>
                            <a class="tautan-hapus" href="hapus.php?id=<?php echo (int) $barang["id"]; ?>" data-konfirmasi-hapus="Hapus barang <?php echo htmlspecialchars($barang["nama_barang"]); ?>?">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require "footer.php"; ?>
