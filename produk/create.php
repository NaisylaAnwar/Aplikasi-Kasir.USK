<?php 
session_start();
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $nama     = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    $harga    = $_POST['harga_jual'];
    $stok     = $_POST['stok'];

    $query = "INSERT INTO produk (nama_produk, kategori, harga_jual, stok) 
              VALUES ('$nama', '$kategori', '$harga', '$stok')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil ditambah!'); window.location='index.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Produk - KasirKu</title>
</head>
<body style="background-color: #fdf2f8; font-family: 'Segoe UI', sans-serif;">

<div class="form-container">
    <a href="index.php" class="btn-kembali">⬅️ Kembali ke Daftar Produk</a>

    <h2 style="color: #880e4f; margin: 0 0 30px 0; text-align: center;">Tambah Produk</h2>
    
    <form action="" method="POST">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" placeholder="Masukkan nama barang..." required>

        <label>Kategori</label>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="Sembako">Sembako</option>
            <option value="Makanan">Makanan</option>
            <option value="Minuman">Minuman</option>
            <option value="Lainnya">Lainnya</option>
        </select>

        <label>Harga Jual (Rp)</label>
        <input type="number" name="harga_jual" placeholder="Contoh: 5000" required>

        <label>Stok Awal</label>
        <input type="number" name="stok" placeholder="Jumlah stok..." required>

        <button type="submit" name="simpan" class="btn-simpan">Simpan</button>
    </form>
</div>
</body>
</html>