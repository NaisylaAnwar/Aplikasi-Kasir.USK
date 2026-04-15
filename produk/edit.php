<?php
include '../koneksi.php';

if(!isset($_GET['id'])) {
    header("Location: index.php");
}

$id = intval($_GET['id']);

$data = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id");
$row = mysqli_fetch_assoc($data);

if(!$row) {
    echo "Data tidak ditemukan!";
    exit;
}

if(isset($_POST['update'])) {
    $nama = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    $update = mysqli_query($conn, "UPDATE produk SET 
        nama_produk='$nama',
        kategori='$kategori',
        harga_jual='$harga',
        stok='$stok'
        WHERE id=$id
    ");

    if($update) {
        header("Location: index.php?msg=edit_sukses");
    } else {
        echo "Gagal update!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>

<h2>Edit Produk</h2>

<form method="POST">
    <label>Nama Produk</label><br>
    <input type="text" name="nama_produk" value="<?= $row['nama_produk']; ?>" required><br><br>

    <label>Kategori</label><br>
    <input type="text" name="kategori" value="<?= $row['kategori']; ?>" required><br><br>

    <label>Harga</label><br>
    <input type="number" name="harga_jual" value="<?= $row['harga_jual']; ?>" required><br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" value="<?= $row['stok']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>