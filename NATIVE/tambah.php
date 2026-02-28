<?php
// Memanggil file functions.php
// Di dalamnya ada koneksi database dan fungsi tambah()
require 'functions.php';

// ==================== CEK SUBMIT FORM ====================
// isset($_POST["submit"]) akan bernilai true
// jika tombol SIMPAN ditekan
if (isset($_POST["submit"])) {

    // Memanggil fungsi tambah() dan mengirimkan data dari form
    // Jika berhasil, fungsi tambah() akan mengembalikan nilai > 0
    if (tambah($_POST) > 0) {
        // Jika data berhasil ditambahkan
        echo "
        <script>
            alert('Data berhasil ditambahkan');
            document.location.href = 'index.php'; // kembali ke halaman utama
        </script>
        ";
    } else {
        // Jika data gagal ditambahkan
        echo "
        <script>
            alert('Data gagal ditambahkan');
        </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <!-- Judul halaman -->
    <title>Tambah Data</title>

    <!-- Menghubungkan file CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Judul halaman -->
<h1>Tambah Data Produk</h1>

<!-- 
    FORM TAMBAH DATA
    action=""  → data dikirim ke halaman ini sendiri
    method="post" → data dikirim secara POST
    enctype="multipart/form-data" → wajib untuk upload file (gambar)
-->
<form action="" method="post" enctype="multipart/form-data">
<ul>
    <li>
        <!-- Input nama produk -->
        <label for="nama_produk">Nama Produk</label>
        <input type="text" name="nama_produk" id="nama_produk" required>
        <!-- required → wajib diisi -->
    </li>

    <li>
        <!-- Input harga produk -->
        <label for="harga">Harga</label>
        <input type="text" name="harga" id="harga" required>
    </li>

    <li>
        <!-- Input stok produk -->
        <label for="stok">Stok</label>
        <input type="text" name="stok" id="stok" required>
    </li>

    <li>
        <!-- Input upload gambar -->
        <label for="gambar">Gambar</label>
        <input type="file" name="gambar" id="gambar" required>
        <!-- name="gambar" harus sama dengan $_FILES['gambar'] -->
    </li>

    <li>
        <!-- Tombol submit -->
        <button type="submit" name="submit" class="submit">
            SIMPAN
        </button>
        <!-- name="submit" digunakan untuk cek isset($_POST["submit"]) -->
    </li>
</ul>

<!-- Link kembali ke halaman utama -->
<a href="index.php" class="link">HOME</a>
</form>

</body>
</html>
