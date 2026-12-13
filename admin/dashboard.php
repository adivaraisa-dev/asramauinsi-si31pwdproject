<?php
include '../includes/functions.php';
/** @var mysqli $conn */

// PROTEKSI SESSION: Jika belum login, tendang ke login.php
if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}

// Hitung jumlah data untuk ringkasan dashboard (pakai nama kolom terbaru)
$jml_berita     = mysqli_num_rows(mysqli_query($conn, "SELECT id_berita FROM berita"));
$jml_kategori   = mysqli_num_rows(mysqli_query($conn, "SELECT id_kategori FROM kategori"));
$jml_pengumuman = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pengumuman"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Ma'had UINSI</title>
    <style>
        body { font-family: "Trebuchet MS", sans-serif; margin: 0; background: #f1f5f9; }
        .admin-nav { background: #163322; color: #fff; padding: 16px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #e0b144; }
        .admin-nav a { color: #fff; text-decoration: none; margin-left: 18px; font-weight: bold; }
        .admin-nav a.logout { background: #dc2626; padding: 6px 14px; border-radius: 5px; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px; }
        .card { background: #fff; padding: 24px; border-radius: 8px; border-left: 5px solid #397540; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .card h3 { margin: 0; color: #64748b; font-size: 0.95rem; }
        .card p { font-size: 2rem; font-weight: bold; color: #163322; margin: 10px 0 14px 0; }
        .card a { color: #397540; text-decoration: none; font-weight: bold; font-size: 0.9rem; }
        @media (max-width: 768px) {
            .cards { grid-template-columns: 1fr; }
            .admin-nav { flex-direction: column; gap: 12px; }
        }
    </style>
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
        <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['admin_nama']) ?>!</h2>
        <p>Gunakan panel ini untuk mengelola kategori, berita kegiatan, dan pengumuman asrama.</p>

        <div class="cards">
            <div class="card">
                <h3>Total Berita & Kegiatan</h3>
                <p><?= $jml_berita ?></p>
                <a href="berita.php">Kelola Data Berita &rarr;</a>
            </div>
            <div class="card">
                <h3>Total Kategori Berita</h3>
                <p><?= $jml_kategori ?></p>
                <a href="kategori.php">Kelola Kategori &rarr;</a>
            </div>
            <div class="card">
                <h3>Total Pengumuman</h3>
                <p><?= $jml_pengumuman ?></p>
                <a href="kelola-pengumuman.php">Kelola Pengumuman &rarr;</a>
            </div>
        </div>
    </div>
</body>
</html>
