<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard - KasirKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <div style="padding: 20px; color: var(--primary-color);">
            <h2>KasirKu</h2>
        </div>
        <nav style="padding: 10px;">
            <p style="font-size: 11px; font-weight: bold; color: #999; margin-left: 10px;">UTAMA</p>
            <a href="dashboard.php" style="text-decoration: none; display: block; padding: 10px; color: #666;">📊 Dashboard</a>
            <a href="transaksi.php" style="text-decoration: none; display: block; padding: 10px; color: #666;">🛒 Transaksi</a>
            <a href="produk/index.php" style="text-decoration: none; display: block; padding: 10px; color: #666;">📦 Produk & Stok</a>
            <p style="font-size: 11px; font-weight: bold; color: #999; margin-left: 10px; margin-top: 20px;">ADMIN</p>
            <a href="register/index.php" style="text-decoration: none; display: block; padding: 10px; color: #666;">👤 Registrasi</a>
        </nav>
    </div>

    <div class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="color: #880e4f;">Dashboard</h2>
            <div style="background: #fff; padding: 5px 15px; border-radius: 20px; font-size: 13px; color: #999;">Selasa, 14 April 2026</div>
        </div>

        <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr);">
            <div class="stat-card highlight">
                <small>PENJUALAN HARI INI</small>
                <h3 style="margin: 10px 0;">Rp 2,4jt</h3>
            </div>
            <div class="stat-card">
                <small>TRANSAKSI</small>
                <h3 style="margin: 10px 0;">38</h3>
                <small>Total hari ini</small>
            </div>
            <div class="stat-card">
                <small> STOK PRODUK </small>
                <h3 style="margin: 10px 0;">124</h3>
                <small>5 stok menipis</small>
            </div>
        </div>

        <div style="display: flex; gap: 20px;">
            <div style="flex: 1.5; background: white; padding: 25px; border-radius: 15px;">
                <h4 style="color: #880e4f; margin-top: 0;">Input Transaksi Baru</h4>
                <form action="proses-transaksi.php" method="POST">
    <div class="card">
    <h3>Input Transaksi Baru</h3>
    <br>
    <form action="proses-transaksi.php" method="POST">
        <div class="form-group">
            <label>NAMA PELANGGAN</label>
            <input type="text" name="pelanggan" placeholder="Nama pelanggan (opsional)...">
        </div>

        <div class="form-group">
            <label>PILIH PRODUK</label>
            <select name="id_produk" required>
                <option value="">-- Pilih produk --</option>
                <?php
                include 'koneksi.php';
                $query = mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0");
                while($p = mysqli_fetch_array($query)){
                    echo "<option value='".$p['id']."'>".$p['nama_produk']." (Stok: ".$p['stok'].")</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>JUMLAH</label>
            <input type="number" name="jumlah" value="1" min="1" required>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="reset" class="btn-reset">Reset</button>
            <button type="submit" class="btn-primary" style="flex: 1;">Proses Bayar →</button>
        </div>
    </form>
</div>
        </div>
    </div>
</body>
</html>
