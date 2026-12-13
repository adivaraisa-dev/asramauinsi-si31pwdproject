<?php
include '../includes/functions.php';
/** @var mysqli $conn */

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori = $id"));

if (isset($_POST['update'])) {
    $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    mysqli_query($conn, "UPDATE kategori SET nama_kategori = '$nama_kategori' WHERE id_kategori = $id");
    header("Location: kategori.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <style>
        body { font-family: "Trebuchet MS", sans-serif; margin: 0; background: #f1f5f9; padding: 40px 20px; }
        .card { max-width: 500px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; border-top: 4px solid #d97706; }
        label { display: block; font-weight: bold; margin-bottom: 8px; }
        input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; margin-bottom: 16px; }
        button { padding: 10px 18px; background: #d97706; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        a { margin-left: 10px; color: #64748b; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Kategori</h2>
        <form method="POST">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" value="<?= htmlspecialchars($data['nama_kategori']); ?>" required>
            <button type="submit" name="update">Update</button>
            <a href="kategori.php">Kembali</a>
        </form>
    </div>
</body>
</html>
