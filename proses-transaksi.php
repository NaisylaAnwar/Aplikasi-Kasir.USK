<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pdk = $_POST['id_produk'];
    $qty    = $_POST['jumlah'];
    $plg    = !empty($_POST['pelanggan']) ? $_POST['pelanggan'] : '-';
   
    $pdk_query = mysqli_query($conn, "SELECT * FROM produk WHERE id = '$id_pdk'");
    $pdk       = mysqli_fetch_assoc($pdk_query);

    if ($pdk) {
        $total = $pdk['harga_jual'] * $qty;
        $no_trx = "TRX-" . time();
       
        $id_petugas = 1;

        $insert = mysqli_query($conn, "INSERT INTO transaksi (no_transaksi, pelanggan, petugas_id, total_harga)
                                       VALUES ('$no_trx', '$plg', '$id_petugas', '$total')");

        if ($insert) {
            mysqli_query($conn, "UPDATE produk SET stok = stok - $qty WHERE id = '$id_pdk'");
           
            echo "<script>alert('Berhasil! Data masuk database.'); window.location='transaksi.php';</script>";
        } else {
            die("Gagal Simpan ke Database: " . mysqli_error($conn));
        }
    } else {
        die("Produk tidak ditemukan di database!");
    }
} else {
    die("Error: Form tidak dikirim via POST!");
}
?>
