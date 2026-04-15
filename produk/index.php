<?php
session_start();
include '../koneksi.php'; 

$query = mysqli_query($conn, "SELECT * FROM produk");

$cek_stok = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk WHERE stok <= 10");
$data_stok = mysqli_fetch_assoc($cek_stok);
$jumlah_kritis = $data_stok['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KasirKu - Produk</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { background-color: #fdf2f8; font-family: sans-serif; margin: 0; display: flex; }
        .sidebar { width: 250px; background: rgb(250, 247, 247); height: 100vh; position: fixed; border-right: 1px solid #f5c6cb; }
        .sidebar h2 { color: #e91e63; text-align: center; }
        .sidebar a { display: block; padding: 12px 20px; color: #444; text-decoration: none; }
        .sidebar a.active { background: white; color: #d81b60; font-weight: bold; }
        .main-content { margin-left: 250px; padding: 40px; width: 100%; }
        .card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        .btn-edit { background: #e3f2fd; color: #1976d2; padding: 5px 10px; border-radius: 5px; text-decoration: none; }
        .btn-hapus { background: #ffebee; color: #c62828; padding: 5px 10px; border-radius: 5px; text-decoration: none; }

        .notif {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 10px;
        }
        .notif.success { background: #e0f7fa; color: #006064; }
        .notif.warning { background: #fff5f5; color: #d81b60; border-left: 5px solid #e91e63; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div style="padding: 20px; color: var(--primary-color);">
            <h2>KasirKu</h2>
        </div>
        <nav style="padding: 10px;">
            <p style="font-size: 11px; font-weight: bold; color: #999; margin-left: 10px;">UTAMA</p>
            <a href="../dashboard.php" style="text-decoration: none; display: block; padding: 10px; color: #666;">📊 Dashboard</a>
            <a href="../transaksi.php" style="text-decoration: none; display: block; padding: 10px; color: #666;">🛒 Transaksi</a>
            <a href="../index.php" style="text-decoration: none; display: block; padding: 10px; color: #666;">📦 Produk & Stok</a>
            <p style="font-size: 11px; font-weight: bold; color: #999; margin-left: 10px; margin-top: 20px;">ADMIN</p>
            <a href="../index.php" style="padding: 10px; color: #666;">👤 Registrasi</a>
        </nav>
    </div>
    <div class="main-content">
        <h1 style="color: #880e4f;">Produk & Stok</h1>
        <?php if($jumlah_kritis > 0): ?>
            <div class="notif warning">
                ⚠️ Ada <?php echo $jumlah_kritis; ?> produk stoknya mau habis!
            </div>
        <?php endif; ?>

        <div class="card">
            <div style="margin-bottom: 20px; display: flex; justify-content: space-between;">
                <input type="text" placeholder="Cari produk..." style="padding: 10px; border-radius: 10px; border: 1px solid #ddd; width: 300px;">
                <a href="create.php" style="background: #e91e63; color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none;">+ Tambah Produk</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                        <?php while($row = mysqli_fetch_assoc($query)) { 
                        $id = $row['id'];
                        ?>
                <tr>
                   <td><strong><?= $row['nama_produk']; ?></strong></td>
                  <td><?= $row['kategori']; ?></td>
                  <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                  <td><?= $row['stok']; ?></td>
                  <td>
              <a href="edit.php?id=<?= $id; ?>" class="btn-edit">Edit</a>
              <a href="hapus.php?id=<?= $id; ?>" class="btn-hapus" onclick="return confirm('Hapus produk ini?')">Hapus</a>
             </td>
            </tr>
            <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>