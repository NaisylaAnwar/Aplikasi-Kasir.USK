<?php
include '../koneksi.php';

if(isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO users (username, password, role) 
            VALUES ('$username', '$password', '$role')");

        if($insert) {
            header("Location: index.php?msg=berhasil");
        } else {
            echo "Gagal daftar!";
        }
    }
}

if(isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    header("Location: index.php?msg=hapus");
}

$data_user = mysqli_query($conn, "SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registrasi User - KasirKu</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>
    <div class="container">
        <h2>Registrasi User Baru</h2>
        <div class="card" style="margin-bottom: 20px;">
            <form method="POST">
    <input type="text" name="nama" placeholder="Masukkan nama lengkap..." required>
    <input type="text" name="username" placeholder="Buat username..." required>
    <input type="password" name="password" placeholder="Masukkan password..." required>

    <select name="role">
        <option value="admin">Admin</option>
        <option value="petugas">Petugas</option>
    </select>

    <button type="submit" name="tambah">Daftarkan User</button>
</form>
                <a href="../dashboard.php" class="btn-secondary" style="margin-top: 15px; background: #95a5a6;">Kembali ke Dashboard</a>
            </form>
        </div>

        <h3>Daftar User</h3>
        <table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Username</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

<?php 
$no = 1;
while($row = mysqli_fetch_assoc($data_user)) { 
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['username']; ?></td>
    <td><?= $row['role']; ?></td>
    <td>
        <?php if($row['role'] == 'admin'): ?>
            Akun aktif
        <?php else: ?>
            <a href="?hapus=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
        <?php endif; ?>
    </td>
</tr>
<?php } ?>
</table>
    </div>
</body>
</html>
