<?php
include '../includes/functions.php';
/** @var mysqli $conn */

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT berita.*, kategori.nama_kategori 
          FROM berita 
          JOIN kategori ON berita.id_kategori = kategori.id_kategori 
          ORDER BY berita.tanggal_berita DESC, berita.id_berita DESC";
$tampilberita = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Berita - Admin Ma'had UINSI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">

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
            <h2>Data Berita & Kegiatan</h2>
            <a href="tambahberita.php" class="btn-tambah">+ Tambah Berita</a>
            <table>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Judul Berita</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($tampilberita)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><img src="/asramauinsi/assets/images/<?= htmlspecialchars($row['foto_berita']); ?>" width="80" style="border-radius:4px;"></td>
                    <td><strong><?= htmlspecialchars($row['judul_berita']); ?></strong></td>
                    <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                    <td><?= date('d M Y', strtotime($row['tanggal_berita'])); ?></td>
                    <td>
                        <a href="editberita.php?id=<?= $row['id_berita']; ?>" class="btn-edit">Edit</a>
                        <a href="hapusberita.php?id=<?= $row['id_berita']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus berita ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
