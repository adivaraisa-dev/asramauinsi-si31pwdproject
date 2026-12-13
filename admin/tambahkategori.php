<?php
include '../includes/functions.php';
/** @var mysqli $conn */

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['simpan'])) {
    $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori')");
    header("Location: kategori.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
    <style>
        body { font-family: "Trebuchet MS", sans-serif; margin: 0; background: #f1f5f9; padding: 40px 20px; }
        .card { max-width: 500px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; border-top: 4px solid #397540; }
        label { display: block; font-weight: bold; margin-bottom: 8px; }
        input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; margin-bottom: 16px; }
        button { padding: 10px 18px; background: #397540; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        a { margin-left: 10px; color: #64748b; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Tambah Kategori Baru</h2>
        <form method="POST">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" required placeholder="Contoh: Kegiatan Asrama">
            <button type="submit" name="simpan">Simpan</button>
            <a href="kategori.php">Kembali</a>
        </form>
    </div>
</body>
</html>
