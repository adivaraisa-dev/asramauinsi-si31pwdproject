<?php
include '../includes/functions.php';
/** @var mysqli $conn */

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['admin_login'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        // Verifikasi hash password
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_login'] = true;
            $_SESSION['admin_nama']  = $row['nama_lengkap'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Username atau password salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - Ma'had UINSI</title>
    <style>
        body { font-family: "Trebuchet MS", sans-serif; background: #163322; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: #fff; padding: 32px; border-radius: 10px; width: 100%; max-width: 360px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); border-top: 5px solid #e0b144; }
        h2 { margin: 0 0 20px 0; color: #163322; text-align: center; }
        label { display: block; margin-bottom: 6px; font-weight: bold; color: #334155; }
        input { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #397540; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 1rem; }
        button:hover { background: #265436; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 14px; text-align: center; font-size: 0.9rem; }
        .back-link { display: block; text-align: center; margin-top: 14px; color: #64748b; text-decoration: none; font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Login Administrator</h2>
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required autofocus>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" name="login">Masuk ke Dashboard</button>
        </form>
        <a href="/asramauinsi/index.php" class="back-link">&larr; Kembali ke Website Utama</a>
    </div>
</body>
</html>
