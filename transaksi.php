<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Transaksi - KasirKu</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #fdf2f8; font-family: sans-serif; margin: 0; display: flex; }
        .sidebar { width: 250px; background: rgb(250, 247, 247); height: 100vh; position: fixed; border-right: 1px solid #f5c6cb; }
        .sidebar h2 { color: #e91e63; text-align: center; }
        .sidebar a { display: block; padding: 12px 20px; color: #444; text-decoration: none; }
        .sidebar a.active { background: white; color: #d81b60; font-weight: bold; }
        .main-content { margin-left: 250px; padding: 40px; width: 100%; }
        .filter-section {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 20px;
        }
        .search-input {
            flex: 1;
            max-width: 300px;
        }

        .transaction-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
        }

        .transaction-table th {
            background-color: #fff9fb;
            color: #880e4f;
            text-align: left;
            padding: 15px;
            font-size: 14px;
        }

        .transaction-table td {
            padding: 12px;
            border-bottom: 1px solid #f5f5f5;
            font-size: 14px;
        }

        .btn-export {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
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
            <a href="register/index.php" style="padding: 10px; color: #666;">👤 Registrasi</a>
        </nav>
    </div>

    <div class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="color: #880e4f;">Riwayat Transaksi</h2>
            <div style="background: #fff; padding: 5px 15px; border-radius: 20px; font-size: 13px; color: #999;">Selasa, 14 April 2026</div>
        </div>

        <div class="stats-grid" style="grid-template-columns: 1.5fr 1fr;">
            <div class="stat-card highlight">
                <small>TOTAL PENDAPATAN</small>
                <h3 style="margin: 10px 0;">Rp 2,4jt</h3>
            </div>
            <div class="stat-card">
                <small>TOTAL TRANSAKSI BERHASIL</small>
                <h3 style="margin: 10px 0;">40</h3>
            </div>
        </div>

        <div style="background: white; padding: 25px; border-radius: 20px; margin-top: 20px;">
            <div class="filter-section">
                <input type="text" class="search-input" placeholder="Cari no. transaksi...">
                <input type="date" value="2026-04-13" style="width: auto;">
                <div style="flex: 1;"></div> <button class="btn-export">+ Ekspor CSV</button>
            </div>

            <table class="transaction-table">
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Waktu</th>
                        <th>Pelanggan</th>
                        <th>Petugas</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
    <?php
    include 'koneksi.php';
    $query = mysqli_query($conn, "SELECT transaksi.*, users.username
                                 FROM transaksi
                                 JOIN users ON transaksi.petugas_id = users.id
                                 ORDER BY transaksi.waktu DESC");
   
    while($row = mysqli_fetch_array($query)){
    ?>
    <tr>
        <td>#<?php echo $row['no_transaksi']; ?></td>
        <td><?php echo date('H:i', strtotime($row['waktu'])); ?></td>
        <td><?php echo $row['pelanggan']; ?></td>
        <td><?php echo ucfirst($row['username']); ?></td>
        <td><strong>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></strong></td>
    </tr>
    <?php } ?>
</tbody>
            </table>
            <p style="text-align: center; color: #999; font-size: 12px; margin-top: 20px;">Menampilkan 4 transaksi terbaru</p>
        </div>
    </div>
</body>
</html>
