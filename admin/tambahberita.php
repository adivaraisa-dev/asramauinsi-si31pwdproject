<?php
include '../includes/functions.php';
/** @var mysqli $conn */

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit();
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori");

if (isset($_POST['simpan'])) {
    $id_kategori    = (int)$_POST['id_kategori'];
    $judul_berita   = mysqli_real_escape_string($conn, $_POST['judul_berita']);
    $tanggal_berita = $_POST['tanggal_berita'];
    $isi_berita     = mysqli_real_escape_string($conn, $_POST['isi_berita']);

    $foto      = $_FILES['foto_berita']['name'];
    $tmp       = $_FILES['foto_berita']['tmp_name'];
    $folder    = "../assets/images/";
    $foto_baru = uniqid() . "-" . basename($foto);

    move_uploaded_file($tmp, $folder . $foto_baru);

    $query = "INSERT INTO berita (id_kategori, judul_berita, tanggal_berita, isi_berita, foto_berita) 
              VALUES ('$id_kategori', '$judul_berita', '$tanggal_berita', '$isi_berita', '$foto_baru')";

    if (mysqli_query($conn, $query)) {
        // Ambil ID berita yang baru saja disimpan
        $id_berita_baru = mysqli_insert_id($conn);

        // Simpan banyak foto dokumentasi jika admin mengunggahnya
        if (!empty($_FILES['dokumentasi']['name'][0])) {
            foreach ($_FILES['dokumentasi']['tmp_name'] as $key => $tmp_dok) {
                $nama_asli = $_FILES['dokumentasi']['name'][$key];
                if ($nama_asli != "") {
                    $nama_dok = uniqid() . "-dok-" . basename($nama_asli);
                    move_uploaded_file($tmp_dok, $folder . $nama_dok);
                    mysqli_query($conn, "INSERT INTO dokumentasi_berita (id_berita, foto_dok, keterangan) 
                                         VALUES ('$id_berita_baru', '$nama_dok', '$judul_berita')");
                }
            }
        }

        header("Location: berita.php");
        exit();
    } else {
        echo "Gagal Insert Data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Berita</title>
    <style>
        body { font-family: "Trebuchet MS", sans-serif; margin: 0; background: #f1f5f9; padding: 30px 20px; }
        .card { max-width: 650px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; border-top: 4px solid #397540; }
        label { display: block; font-weight: bold; margin: 12px 0 6px 0; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        button { margin-top: 16px; padding: 10px 20px; background: #397540; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        a { margin-left: 10px; color: #64748b; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Tambah Berita Baru</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label>Nama Kategori</label>
            <select name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php while ($row = mysqli_fetch_assoc($kategori)): ?>
                    <option value="<?= $row['id_kategori']; ?>"><?= htmlspecialchars($row['nama_kategori']); ?></option>
                <?php endwhile; ?>
            </select>

            <label>Judul Berita</label>
            <input type="text" name="judul_berita" required>

            <label>Tanggal Berita</label>
            <input type="date" name="tanggal_berita" value="<?= date('Y-m-d'); ?>" required>

            <label>Isi Berita</label>
            <textarea name="isi_berita" rows="6" required></textarea>

            <label>Foto Utama Berita (Cover)</label>
            <input type="file" name="foto_berita" accept="image/*" required>

            <label>Foto Dokumentasi Tambahan (Opsional - Bisa pilih banyak foto sekaligus)</label>
            <input type="file" name="dokumentasi[]" accept="image/*" multiple>

            <button type="submit" name="simpan">Simpan</button>
            <a href="berita.php">Kembali</a>
        </form>
    </div>
</body>
</html>
