<?php
// Memanggil file functions.php
// Biasanya berisi koneksi database dan fungsi query()
require 'functions.php';

// Mengambil seluruh data dari tabel barang
// Hasilnya disimpan dalam variabel $barang (array)
$barang = query("SELECT * FROM barang");
?>

<html>
<head>
    <!-- Judul halaman di tab browser -->
    <title>Halaman Admin</title>

    <!-- Menghubungkan file CSS untuk styling -->
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Header halaman -->
    <div class="header">
        <h1>Daftar Barang</h1>
    </div>

    <!-- Link untuk menuju halaman tambah data produk -->
    <a href="tambah.php" class="tambah">TAMBAH DATA PRODUK</a>

    <!-- Tabel untuk menampilkan data barang -->
    <table border="1" cellpadding="10" cellspacing="0">
        <br><br>

        <!-- Baris judul kolom -->
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Gambar Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php $i = 1; // Variabel penomoran (opsional) ?>

        <!-- Looping untuk menampilkan semua data barang -->
        <?php foreach ($barang as $row) : ?>
        <tr>
            <!-- Menampilkan ID barang -->
            <td><?= $row["id"]; ?></td>

            <!-- Menampilkan nama produk -->
            <td><?= $row["nama_produk"]; ?></td>

            <!-- Menampilkan gambar produk -->
            <td>
                <?php if ($row["gambar"] != ""): ?>
                    <!-- Jika ada gambar, tampilkan -->
                    <img src="img/<?= $row["gambar"]; ?>" width="100">
                <?php else: ?>
                    <!-- Jika tidak ada gambar -->
                    Tidak ada gambar
                <?php endif; ?>
            </td>

            <!-- Menampilkan harga produk -->
            <td><?= $row["harga"]; ?></td>

            <!-- Menampilkan stok produk -->
            <td><?= $row["stok"]; ?></td>

            <!-- Tombol aksi -->
            <td>
                <!-- Mengurangi stok -->
                <a href="kurangStok.php?id=<?= $row['id']; ?>" class="hapus">−</a>

                <!-- Menambah stok -->
                <a href="tambahStok.php?id=<?= $row['id']; ?>" class="tambah">+</a>

                <!-- Edit data produk -->
                <a href="edit.php?id=<?= $row['id']; ?>" class="tambah">Edit</a>

                <!-- Hapus data produk -->
                <!-- Ada konfirmasi sebelum menghapus -->
                <a href="hapus.php?id=<?= $row['id']; ?>"
                   class="hapus"
                   onclick="return confirm('Yakin mau hapus?');">
                   Hapus
                </a>
            </td>
        </tr>
        <?php $i++; // Menambah nomor ?>
        <?php endforeach; ?>
    </table>
</body>
</html>
