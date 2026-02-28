<?php
//note: semua komen digenerate oleh ai :D, malas hapus hehe
// Memanggil file functions.php
// Biasanya berisi koneksi database dan fungsi-fungsi seperti query() dan ubah()
require 'functions.php';

// Mengambil id dari URL (contoh: edit.php?id=3)
$id = $_GET["id"];

// Mengambil data barang berdasarkan id
// [0] karena hasil query berupa array
$barang = query("SELECT * FROM barang WHERE id = $id")[0];

// Mengecek apakah tombol submit ditekan
if (isset($_POST["submit"])) {

    // Memanggil fungsi ubah() untuk mengubah data di database
    // Jika berhasil (nilai > 0)
    if (ubah($_POST) > 0) {
        echo "
        <script>
            alert('Data berhasil diubah');
            document.location.href = 'index.php';
        </script>
        ";
    } else {
        // Jika gagal mengubah data
        echo "
        <script>
            alert('Data gagal diubah');
        </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <!-- Menghubungkan file CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Data Produk</h1>

<!-- 
Form untuk mengubah data produk
enctype multipart/form-data wajib jika ada upload file
-->
<form action="" method="post" enctype="multipart/form-data">

<!-- Menyimpan id barang (tidak ditampilkan ke user) -->
<input type="hidden" name="id" value="<?= $barang['id']; ?>">

<!-- Menyimpan nama gambar lama -->
<input type="hidden" name="gambarLama" value="<?= $barang['gambar']; ?>">

<ul>
    <li>
        <!-- Input nama produk -->
        <label for="nama_produk">Nama Produk</label>
        <input type="text" name="nama_produk" id="nama_produk"
        value="<?= $barang['nama_produk']; ?>" required>
    </li>

    <li>
        <!-- Input harga produk -->
        <label for="harga">Harga</label>
        <input type="text" name="harga" id="harga"
        value="<?= $barang['harga']; ?>" required>
    </li>

    <li>
        <!-- Input stok produk -->
        <label for="stok">Stok</label>
        <input type="text" name="stok" id="stok"
        value="<?= $barang['stok']; ?>" required>
    </li>

    <li>
        <!-- Upload gambar -->
        <label for="gambar">Gambar</label><br>

        <!-- Jika gambar lama ada, tampilkan -->
        <?php if ($barang['gambar'] != ""): ?>
            <img src="img/<?= $barang['gambar']; ?>" width="100"><br>
        <?php endif; ?>

        <!-- Input file gambar baru -->
        <input type="file" name="gambar" id="gambar">
        <small>Kosongkan jika tidak ingin mengganti gambar</small>
    </li>

    <li>
        <!-- Tombol submit -->
        <button type="submit" name="submit" class="submit">
            UBAH
        </button>
    </li>
</ul>

<!-- Link untuk membatalkan edit -->
<a href="index.php" class="link">BATAL</a>
</form>

</body>
</html>
