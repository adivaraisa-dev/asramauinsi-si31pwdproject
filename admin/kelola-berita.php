<?php
include '../includes/functions.php';
/** @var mysqli $conn */

// Proteksi Session Admin
if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}

// === PROSES TAMBAH BERITA (CREATE) ===
if (isset($_POST['tambah'])) {
    $judul    = mysqli_real_escape_string($conn, $_POST['judul']);
    $tanggal  = $_POST['tanggal'];
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $isi      = mysqli_real_escape_string($conn, $_POST['isi']);

    // Upload Gambar ke folder assets/images/
    $nama_file = time() . '_' . basename($_FILES['gambar']['name']);
    $target    = "../assets/images/" . $nama_file;
    move_uploaded_file($_FILES['gambar']['tmp_name'], $target);

    mysqli_query($conn, "INSERT INTO berita (judul, tanggal, kategori, gambar, isi) VALUES ('$judul', '$tanggal', '$kategori', '$nama_file', '$isi')");
    header("Location: kelola-berita.php?pesan=sukses");
    exit;
}

// === PROSES UPDATE BERITA (UPDATE) ===
if (isset($_POST['update'])) {
    $id       = (int)$_POST['id'];
    $judul    = mysqli_real_escape_string($conn, $_POST['judul']);
    $tanggal  = $_POST['tanggal'];
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $isi      = mysqli_real_escape_string($conn, $_POST['isi']);

    // Cek apakah admin mengunggah gambar baru
    if (!empty($_FILES['gambar']['name'])) {
        $nama_file = time() . '_' . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/images/" . $nama_file);
        mysqli_query($conn, "UPDATE berita SET judul='$judul', tanggal='$tanggal', kategori='$kategori', gambar='$nama_file', isi='$isi' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE berita SET judul='$judul', tanggal='$tanggal', kategori='$kategori', isi='$isi' WHERE id=$id");
    }
    header("Location: kelola-berita.php?pesan=diubah");
    exit;
}

// === PROSES HAPUS BERITA (DELETE) ===
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM berita WHERE id = $id");
    header("Location: kelola-berita.php?pesan=dihapus");
    exit;
}

// Ambil data jika tombol Edit diklik
$data_edit = null;
if (isset($_GET['edit'])) {
    $id_edit = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM berita WHERE id = $id_edit");
    $data_edit = mysqli_fetch_assoc($res);
}

// Ambil semua data berita terbaru (READ)
$semua_berita = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC, id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Berita - Admin Ma'had UINSI</title>
    <style>
        body { font-family: "Trebuchet MS", sans-serif; margin: 0; background: #f1f5f9; }
        .admin-nav { background: #163322; color: #fff; padding: 16px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #e0b144; }
        .admin-nav a { color: #fff; text-decoration: none; margin-left: 18px; font-weight: bold; }
        .admin-nav a.logout { background: #dc2626; padding: 6px 14px; border-radius: 5px; }
        .container { max-width: 1050px; margin: 30px auto; padding: 0 20px; }
        .box { background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-bottom: 24px; border-top: 4px solid #397540; }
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
        <!-- Form Tambah / Edit Berita -->
        <div class="box">
            <h2><?= $data_edit ? 'Edit Berita' : 'Tambah Berita & Kegiatan Baru' ?></h2>
            <form method="POST" enctype="multipart/form-data">
                <?php if ($data_edit): ?>
                    <input type="hidden" name="id" value="<?= $data_edit['id'] ?>">
                <?php endif; ?>

                <label>Judul Berita</label>
                <input type="text" name="judul" required value="<?= $data_edit ? htmlspecialchars($data_edit['judul']) : '' ?>">

                <label>Kategori</label>
                <select name="kategori" required>
                    <?php $kat = $data_edit ? $data_edit['kategori'] : ''; ?>
                    <option value="Kegiatan Asrama" <?= $kat == 'Kegiatan Asrama' ? 'selected' : '' ?>>Kegiatan Asrama</option>
                    <option value="Dokumentasi Acara" <?= $kat == 'Dokumentasi Acara' ? 'selected' : '' ?>>Dokumentasi Acara</option>
                    <option value="Aktivitas Mahasiswa" <?= $kat == 'Aktivitas Mahasiswa' ? 'selected' : '' ?>>Aktivitas Mahasiswa</option>
                    <option value="Artikel Kehidupan" <?= $kat == 'Artikel Kehidupan' ? 'selected' : '' ?>>Artikel Kehidupan</option>
                </select>

                <label>Tanggal Kegiatan</label>
                <input type="date" name="tanggal" required value="<?= $data_edit ? $data_edit['tanggal'] : date('Y-m-d') ?>">

                <label>Foto Dokumentasi <?= $data_edit ? '(Kosongkan jika tidak ingin mengganti foto)' : '' ?></label>
                <input type="file" name="gambar" accept="image/*" <?= $data_edit ? '' : 'required' ?>>

                <label>Isi Berita</label>
                <textarea name="isi" rows="5" required><?= $data_edit ? htmlspecialchars($data_edit['isi']) : '' ?></textarea>

                <?php if ($data_edit): ?>
                    <button type="submit" name="update">Simpan Perubahan</button>
                    <a href="kelola-berita.php" style="margin-left:10px; color:#64748b;">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah">Publikasikan Berita</button>
                <?php endif; ?>
            </form>
        </div>

        <!-- Tabel Daftar Berita -->
        <div class="box">
            <h2>Daftar Berita Tersimpan</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Judul & Kategori</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($semua_berita)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><img src="/asramauinsi/assets/images/<?= htmlspecialchars($row['gambar']) ?>" width="80" style="border-radius:4px;"></td>
                        <td>
                            <strong><?= htmlspecialchars($row['judul']) ?></strong><br>
                            <small style="color:#397540;"><?= htmlspecialchars($row['kategori']) ?></small>
                        </td>
                        <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                        <td>
                            <a href="?edit=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                            <a href="?hapus=<?= $row['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus berita ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
