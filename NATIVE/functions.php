<?php
// ==================== KONEKSI DATABASE ====================
// Membuat koneksi ke database MySQL
// host     : localhost
// username : root
// password : (kosong)
// database : kasir
$conn = mysqli_connect("localhost", "root", "", "kasir");

// ==================== FUNGSI QUERY ====================
// Fungsi ini digunakan untuk menjalankan perintah SELECT
// dan mengembalikan hasilnya dalam bentuk array ассоciative
function query($query){
    global $conn; // Mengambil variabel koneksi dari luar fungsi

    // Menjalankan query ke database
    $result = mysqli_query($conn, $query);

    // Menyiapkan array kosong untuk menampung data
    $rows = [];

    // Mengambil data satu per satu dari hasil query
    // lalu memasukkannya ke dalam array $rows
    while ($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }

    // Mengembalikan seluruh data
    return $rows;
}

// ==================== FUNGSI UPLOAD GAMBAR ====================
// Fungsi ini digunakan untuk:
// 1. Mengecek apakah gambar dipilih
// 2. Mengecek ekstensi file (jpg, jpeg, png)
// 3. Mengecek ukuran file
// 4. Mengganti nama file agar unik
// 5. Memindahkan file ke folder img/
function upload(){
    // Mengambil informasi file dari form
    $namaFile   = $_FILES['gambar']['name'];     // Nama file asli
    $ukuranFile = $_FILES['gambar']['size'];     // Ukuran file
    $error      = $_FILES['gambar']['error'];    // Kode error upload
    $tmpName    = $_FILES['gambar']['tmp_name']; // Lokasi file sementara

    // CEK: apakah user tidak memilih gambar
    // Error 4 berarti tidak ada file yang diupload
    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    // CEK: ekstensi file yang diperbolehkan
    $ekstensiValid = ['jpg', 'jpeg', 'png'];

    // Memisahkan nama file berdasarkan titik (.)
    $ekstensiGambar = explode('.', $namaFile);

    // Mengambil ekstensi terakhir dan mengubah ke huruf kecil
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    // Jika ekstensi tidak ada di daftar yang diperbolehkan
    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    // CEK: ukuran file (maksimal 2MB)
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar!');</script>";
        return false;
    }

    // Membuat nama file baru yang unik
    // Tujuannya agar tidak terjadi nama file yang sama
    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // Memindahkan file dari folder sementara ke folder img/
    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    // Mengembalikan nama file baru
    return $namaFileBaru;
}

// ==================== FUNGSI TAMBAH DATA ====================
// Digunakan untuk menambahkan data barang baru ke database
function tambah($data){
    global $conn;

    // Mengamankan input agar tidak terjadi XSS
    $nama_produk = htmlspecialchars($data["nama_produk"]);
    $harga       = htmlspecialchars($data["harga"]);
    $stok        = htmlspecialchars($data["stok"]);

    // Memanggil fungsi upload gambar
    $gambar = upload();

    // Jika upload gagal, proses tambah dibatalkan
    if (!$gambar) {
        return false;
    }

    // Query INSERT data ke tabel barang
    $query = "INSERT INTO barang VALUES
              ('', '$nama_produk', '$gambar', '$harga', '$stok')";

    mysqli_query($conn, $query);

    // Mengembalikan jumlah baris yang terpengaruh
    return mysqli_affected_rows($conn);
}

// ==================== FUNGSI HAPUS DATA ====================
// Digunakan untuk menghapus data barang berdasarkan ID
function hapus($id){
    global $conn;

    // Mengambil data barang untuk mengetahui nama gambar
    $barang = query("SELECT * FROM barang WHERE id = $id")[0];

    // Jika ada gambar, hapus juga file gambarnya
    if ($barang['gambar'] != "" && file_exists("img/" . $barang['gambar'])) {
        unlink("img/" . $barang['gambar']);
    }

    // Menghapus data dari database
    mysqli_query($conn, "DELETE FROM barang WHERE id = $id");

    return mysqli_affected_rows($conn);
}

// ==================== FUNGSI UBAH DATA ====================
// Digunakan untuk mengubah data barang
function ubah($data){
    global $conn;

    // Mengambil data dari form
    $id           = $data["id"];
    $nama_produk  = htmlspecialchars($data["nama_produk"]);
    $harga        = htmlspecialchars($data["harga"]);
    $stok         = htmlspecialchars($data["stok"]);
    $gambarLama   = htmlspecialchars($data["gambarLama"]);

    // CEK: apakah user upload gambar baru
    if ($_FILES['gambar']['error'] === 4) {
        // Jika tidak upload gambar baru, pakai gambar lama
        $gambar = $gambarLama;
    } else {
        // Jika upload gambar baru
        $gambar = upload();
        if (!$gambar) {
            return false;
        }

        // Hapus gambar lama dari folder
        if ($gambarLama != "" && file_exists("img/" . $gambarLama)) {
            unlink("img/" . $gambarLama);
        }
    }

    // Query UPDATE data
    $query = "UPDATE barang SET
                nama_produk = '$nama_produk',
                gambar = '$gambar',
                harga = '$harga',
                stok = '$stok'
              WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// ==================== FUNGSI TAMBAH & KURANG STOK ====================
// Menambah stok barang sebanyak 1
function tambahStok($id){
    global $conn;

    mysqli_query($conn, 
        "UPDATE barang SET stok = stok + 1 WHERE id = $id"
    );

    return mysqli_affected_rows($conn);
}

// Mengurangi stok barang sebanyak 1
// Stok tidak boleh kurang dari 0
function kurangStok($id){
    global $conn;

    mysqli_query($conn, 
        "UPDATE barang SET stok = stok - 1 
         WHERE id = $id AND stok > 0"
    );

    return mysqli_affected_rows($conn);
}
