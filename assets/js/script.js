/*
========================================
Nama file : Kelas_UAS_07TPLE007_Nyoman_Astika.php
Nama mahasiswa: NYOMAN ASTIKA
Tanggal uas : 19 Desember 2026
Kelas : 07TPLE007
========================================
*/

document.addEventListener("DOMContentLoaded", function () {
    const tautanHapus = document.querySelectorAll("[data-konfirmasi-hapus]");
    tautanHapus.forEach(function (tautan) {
        tautan.addEventListener("click", function (event) {
            const pesan = tautan.getAttribute("data-konfirmasi-hapus") || "Hapus data ini?";
            if (!window.confirm(pesan)) {
                event.preventDefault();
            }
        });
    });

    const formBarang = document.getElementById("formBarang");
    if (!formBarang) {
        return;
    }

    formBarang.addEventListener("submit", function (event) {
        bersihkanPesanError(formBarang);

        const kode = formBarang.kode_barang.value.trim().toUpperCase();
        const nama = formBarang.nama_barang.value.trim();
        const harga = formBarang.harga.value.trim();
        const stok = formBarang.stok.value.trim();
        const daftarError = [];

        if (!/^[A-Z0-9]{3,20}$/.test(kode)) {
            daftarError.push({
                field: "kode_barang",
                pesan: "Kode barang 3-20 karakter, hanya huruf dan angka."
            });
        }

        if (nama.length < 3) {
            daftarError.push({
                field: "nama_barang",
                pesan: "Nama barang minimal 3 karakter."
            });
        }

        if (harga === "" || Number(harga) <= 0) {
            daftarError.push({
                field: "harga",
                pesan: "Harga harus lebih dari 0."
            });
        }

        if (stok === "" || Number(stok) < 0 || !Number.isInteger(Number(stok))) {
            daftarError.push({
                field: "stok",
                pesan: "Stok harus bilangan bulat 0 atau lebih."
            });
        }

        if (daftarError.length > 0) {
            event.preventDefault();
            daftarError.forEach(function (item) {
                tampilkanErrorField(formBarang[item.field], item.pesan);
            });
        } else {
            formBarang.kode_barang.value = kode;
        }
    });
});

function bersihkanPesanError(form) {
    form.querySelectorAll(".pesan-error-field").forEach(function (el) {
        el.remove();
    });
    form.querySelectorAll(".tidak-valid").forEach(function (el) {
        el.classList.remove("tidak-valid");
    });
}

function tampilkanErrorField(input, pesan) {
    if (!input) {
        return;
    }
    input.classList.add("tidak-valid");
    const info = document.createElement("small");
    info.className = "pesan-error-field";
    info.textContent = pesan;
    input.parentElement.appendChild(info);
}
