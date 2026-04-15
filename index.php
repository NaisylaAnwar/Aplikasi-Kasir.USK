<?php
session_start();
 ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login - KasirKu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <h2 style="color: #880e4f; margin-bottom: 5px;">Selamat Datang</h2>
            <p style="color: #999; font-size: 14px;">Silakan masukan username dan password</p>
            
            <form action="dashboard.php" method="POST">
                <div class="form-group">
                    <label style="font-size: 12px; font-weight: bold;">USERNAME</label>
                    <input type="text" name="username" placeholder="username" required>
                </div>
                <div class="form-group">
                    <label style="font-size: 12px; font-weight: bold;">PASSWORD</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-primary">Login</button>
            </form>
        </div>
    </div>
</body>
</html>