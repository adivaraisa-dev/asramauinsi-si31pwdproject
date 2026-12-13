<?php
include '../includes/functions.php';
/** @var mysqli $conn */

// Proteksi Session Admin
if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}

// === TAMBAH PENGUMUMAN (CREATE) ===
if (isset($_POST['tambah'])) {
    $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi     = mysqli_real_escape_string($conn, $_POST['isi']);
    $status  = mysqli_real_escape_string($conn, $_POST['status']);
    $tanggal = $_POST['tanggal'];

    mysqli_query($conn, "INSERT INTO pengumuman (judul, isi, status, tanggal) VALUES ('$judul', '$isi', '$status', '$tanggal')");
    header("Location: kelola-pengumuman.php?pesan=sukses");
    exit;
}

// === UPDATE PENGUMUMAN (UPDATE) ===
if (isset($_POST['update'])) {
    $id      = (int)$_POST['id'];
    $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi     = mysqli_real_escape_string($conn, $_POST['isi']);
    $status  = mysqli_real_escape_string($conn, $_POST['status']);
    $tanggal = $_POST['tanggal'];

    mysqli_query($conn, "UPDATE pengumuman SET judul='$judul', isi='$isi', status='$status', tanggal='$tanggal' WHERE id=$id");
    header("Location: kelola-pengumuman.php?pesan=diubah");
    exit;
}

// === HAPUS PENGUMUMAN (DELETE) ===
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pengumuman WHERE id = $id");
    header("Location: kelola-pengumuman.php?pesan=dihapus");
    exit;
}

// Ambil data jika klik Edit
$data_edit = null;
if (isset($_GET['edit'])) {
    $id_edit = (int)$_GET['edit'];
    $data_edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengumuman WHERE id = $id_edit"));
}

// Ambil semua pengumuman (READ)
$semua_pengumuman = mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY tanggal DESC, id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pengumuman - Admin Ma'had UINSI</title>
    <style>
        body { font-family: "Trebuchet MS", sans-serif; margin: 0; background: #f1f5f9; }
        .admin-nav { background: #163322; color: #fff; padding: 16px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #e0b144; }
        .admin-nav a { color: #fff; text-decoration: none; margin-left: 18px; font-weight: bold; }
        .admin-nav a.logout { background: #dc2626; padding: 6px 14px; border-radius: 5px; }
        .container { max-width: 1050px; margin: 30px auto; padding: 0 20px; }
        .box { background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-bottom: 24px; border-top: 4px solid #e0b144; }
        label { display: block; font-weight: bold; margin: 12px 0 6px 0; color: #1e293b; }
        input[type="text"], input[type="date"], select, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        button { margin-top: 16px; padding: 11px 20px; background: #397540; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        button:hover { background: #265436; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 10px; text-align: left; font-size: 0.92rem; }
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
            <a href="kelola-berita.php">Kelola Berita</a>
            <a href="kelola-pengumuman.php">Kelola Pengumuman</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="box">
            <h2><?= $data_edit ? 'Edit Pengumuman' : 'Tambah Informasi & Pengumuman Baru' ?></h2>
            <form method="POST">
                <?php if ($data_edit): ?>
                    <input type="hidden" name="id" value="<?= $data_edit['id'] ?>">
                <?php endif; ?>

                <label>Judul Pengumuman</label>
                <input type="text" name="judul" required value="<?= $data_edit ? htmlspecialchars($data_edit['judul']) : '' ?>">

                <label>Tanggal Terbit</label>
                <input type="date" name="tanggal" required value="<?= $data_edit ? $data_edit['tanggal'] : date('Y-m-d') ?>">

                <label>Status Tampil di Website</label>
                <select name="status">
                    <?php $st = $data_edit ? $data_edit['status'] : 'Aktif'; ?>
                    <option value="Aktif" <?= $st == 'Aktif' ? 'selected' : '' ?>>Aktif (Tampilkan ke Visitor)</option>
                    <option value="Arsip" <?= $st == 'Arsip' ? 'selected' : '' ?>>Arsip (Sembunyikan)</option>
                </select>

                <label>Isi Pengumuman</label>
                <textarea name="isi" rows="4" required><?= $data_edit ? htmlspecialchars($data_edit['isi']) : '' ?></textarea>

                <?php if ($data_edit): ?>
                    <button type="submit" name="update">Simpan Perubahan</button>
                    <a href="kelola-pengumuman.php" style="margin-left:10px; color:#64748b;">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah">Terbitkan Pengumuman</button>
                <?php endif; ?>
            </form>
        </div>

        <div class="box">
            <h2>Daftar Pengumuman</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul & Isi Ringkas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($semua_pengumuman)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <strong><?= htmlspecialchars($row['judul']) ?></strong><br>
                            <small style="color:#475569;"><?= htmlspecialchars($row['isi']) ?></small>
                        </td>
                        <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                        <td><strong><?= $row['status'] ?></strong></td>
                        <td>
                            <a href="?edit=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                            <a href="?hapus=<?= $row['id'] ?>" class="btn-hapus" onclick="return confirm('Hapus pengumuman ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
