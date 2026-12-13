<?php
include '../includes/functions.php';
/** @var mysqli $conn */

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_GET['id'];
$berita = mysqli_query($conn, "SELECT * FROM berita WHERE id_berita = '$id'");
$data = mysqli_fetch_assoc($berita);
$kategori = mysqli_query($conn, "SELECT * FROM kategori");

if (isset($_POST['simpan'])) {
    $id_kategori    = (int)$_POST['id_kategori'];
    $judul_berita   = mysqli_real_escape_string($conn, $_POST['judul_berita']);
    $isi_berita     = mysqli_real_escape_string($conn, $_POST['isi_berita']);
    $tanggal_berita = $_POST['tanggal_berita'];

    if ($_FILES['foto_berita']['name'] != "") {
        $foto      = $_FILES['foto_berita']['name'];
        $tmp       = $_FILES['foto_berita']['tmp_name'];
        $folder    = "../assets/images/";
        $foto_baru = uniqid() . "-" . basename($foto);

        // Hapus foto lama jika ada
        if (!empty($data['foto_berita']) && file_exists($folder . $data['foto_berita'])) {
            unlink($folder . $data['foto_berita']);
        }
        move_uploaded_file($tmp, $folder . $foto_baru);
    } else {
        $foto_baru = $data['foto_berita'];
    }

    $query = "UPDATE berita SET
                id_kategori = '$id_kategori',
                judul_berita = '$judul_berita',
                tanggal_berita = '$tanggal_berita',
                isi_berita = '$isi_berita',
                foto_berita = '$foto_baru'
              WHERE id_berita = '$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: berita.php");
        exit();
    } else {
        echo "Gagal Update Data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Berita</title>
    <style>
        body { font-family: "Trebuchet MS", sans-serif; margin: 0; background: #f1f5f9; padding: 30px 20px; }
        .card { max-width: 650px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; border-top: 4px solid #d97706; }
        label { display: block; font-weight: bold; margin: 12px 0 6px 0; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        button { margin-top: 16px; padding: 10px 20px; background: #d97706; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        a { margin-left: 10px; color: #64748b; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Berita</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label>Nama Kategori</label>
            <select name="id_kategori" required>
                <?php while ($row = mysqli_fetch_assoc($kategori)): ?>
                    <option value="<?= $row['id_kategori']; ?>" <?= ($row['id_kategori'] == $data['id_kategori']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($row['nama_kategori']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Judul Berita</label>
            <input type="text" name="judul_berita" value="<?= htmlspecialchars($data['judul_berita']); ?>" required>

            <label>Tanggal Berita</label>
            <input type="date" name="tanggal_berita" value="<?= $data['tanggal_berita']; ?>" required>

            <label>Isi Berita</label>
            <textarea name="isi_berita" rows="6" required><?= htmlspecialchars($data['isi_berita']); ?></textarea>

            <label>Foto Saat Ini</label>
            <?php if (!empty($data['foto_berita'])): ?>
                <img src="/asramauinsi/assets/images/<?= htmlspecialchars($data['foto_berita']); ?>" width="120" style="border-radius:6px; margin-bottom:8px; display:block;">
            <?php endif; ?>

            <label>Ganti Foto Berita (Opsional)</label>
            <input type="file" name="foto_berita" accept="image/*">

            <button type="submit" name="simpan">Simpan Perubahan</button>
            <a href="berita.php">Kembali</a>
        </form>
    </div>
</body>
</html>
