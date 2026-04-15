<?php
include '../koneksi.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $id = intval($id);

    $hapus = mysqli_query($conn, "DELETE FROM produk WHERE id = $id");

    if($hapus) {
        header("Location: index.php?msg=hapus_sukses");
    } else {
        echo "Gagal menghapus data!";
    }
} else {
    header("Location: index.php");
}
?>