<?php
include '../includes/functions.php';
/** @var mysqli $conn */
include '../includes/head.php';
include '../includes/navbar.php';

$query_berita = mysqli_query($conn, "SELECT berita.*, kategori.nama_kategori 
                                     FROM berita 
                                     JOIN kategori ON berita.id_kategori = kategori.id_kategori 
                                     ORDER BY tanggal_berita DESC, id_berita DESC");
?>

<div class="page-banner">
    <span>DOKUMENTASI & ARTIKEL</span>
    <h1>Berita & Kegiatan Asrama</h1>
    <p>Rangkuman kegiatan pembinaan, dokumentasi acara, dan kisah aktivitas keseharian mahasantri.</p>
</div>

<main class="inner-container">
    <div class="grid-3">
        <?php if (mysqli_num_rows($query_berita) > 0): ?>
            <?php while ($b = mysqli_fetch_assoc($query_berita)): ?>
                <article class="card-item">
                    <img src="/asramauinsi/assets/images/<?= htmlspecialchars($b['foto_berita']) ?>" alt="<?= htmlspecialchars($b['judul_berita']) ?>">
                    <div class="card-item-body">
                        <span class="badge-role"><?= htmlspecialchars($b['nama_kategori']) ?> • <?= date('d M Y', strtotime($b['tanggal_berita'])) ?></span>
                        <h3><?= htmlspecialchars($b['judul_berita']) ?></h3>
                        <p><?= substr(strip_tags($b['isi_berita']), 0, 110) ?>...</p>
                        <a href="/asramauinsi/pages/detail-berita.php?id=<?= $b['id_berita'] ?>" style="color:#397540; font-weight:bold; text-decoration:none;">Baca Selengkapnya &rarr;</a>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="grid-column: 1 / -1; text-align: center; color: #64748b; padding: 30px;">
                Belum ada berita atau kegiatan yang dipublikasikan. 
            </p>
        <?php endif; ?>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
