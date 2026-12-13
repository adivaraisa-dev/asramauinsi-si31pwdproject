<?php
include '../includes/functions.php';
/** @var mysqli $conn */

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit();
}

$tampilkategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id_kategori DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori - Admin Ma'had UINSI</title>
    <style>
        body { font-family: "Trebuchet MS", sans-serif; margin: 0; background: #f1f5f9; }
        .admin-nav { background: #163322; color: #fff; padding: 16px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #e0b144; }
        .admin-nav a { color: #fff; text-decoration: none; margin-left: 18px; font-weight: bold; }
        .admin-nav a.logout { background: #dc2626; padding: 6px 14px; border-radius: 5px; }
        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        .card { background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-top: 4px solid #397540; }
        .btn-tambah { display: inline-block; background: #397540; color: #fff; padding: 10px 16px; border-radius: 6px; text-decoration: none; font-weight: bold; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 10px; text-align: left; }
        th { background: #163322; color: #fff; }
        .btn-edit { background: #d97706; color: #fff; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; }
        .btn-hapus { background: #dc2626; color: #fff; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="admin-nav">
        <div><strong>Panel Admin Ma'had UINSI</strong></div>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="kategori.php">Kategori</a>
            <a href="berita.php">Berita</a>
            <a href="kelola-pengumuman.php">Pengumuman</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Data Kategori Berita</h2>
            <a href="tambahkategori.php" class="btn-tambah">+ Tambah Kategori</a>
            <table>
                <tr>
                    <th width="10%">No</th>
                    <th>Nama Kategori</th>
                    <th width="25%">Aksi</th>
                </tr>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($tampilkategori)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                    <td>
                        <a href="editkategori.php?id=<?= $row['id_kategori']; ?>" class="btn-edit">Edit</a>
                        <a href="hapuskategori.php?id=<?= $row['id_kategori']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
