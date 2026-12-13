<?php
include '../includes/functions.php';
/** @var mysqli $conn */
include '../includes/head.php';
include '../includes/navbar.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = mysqli_query($conn, "SELECT berita.*, kategori.nama_kategori 
                              FROM berita 
                              JOIN kategori ON berita.id_kategori = kategori.id_kategori 
                              WHERE berita.id_berita = $id");
$data = mysqli_fetch_assoc($query);

// Ambil foto-foto dokumentasi untuk berita ini
$list_dok = [];
if ($data) {
    $q_dok = mysqli_query($conn, "SELECT * FROM dokumentasi_berita WHERE id_berita = $id");
    while ($d = mysqli_fetch_assoc($q_dok)) {
        $list_dok[] = [
            'foto' => '/asramauinsi/assets/images/' . $d['foto_dok'],
            'caption' => $d['keterangan']
        ];
    }
}
?>

<main class="inner-container">
    <?php if ($data): ?>
        <article class="content-box">
            <span class="badge-role"><?= htmlspecialchars($data['nama_kategori']) ?> • <?= date('d M Y', strtotime($data['tanggal_berita'])) ?></span>
            <h1 style="color:#163322; margin: 10px 0 18px 0; font-size: 2rem;"><?= htmlspecialchars($data['judul_berita']) ?></h1>
            
            <img src="/asramauinsi/assets/images/<?= htmlspecialchars($data['foto_berita']) ?>" class="gedung-hero-img" alt="<?= htmlspecialchars($data['judul_berita']) ?>">
            
            <div style="margin-top: 20px; color: #334155; line-height: 1.8; font-size: 1.02rem; white-space: pre-line;">
                <?= htmlspecialchars($data['isi_berita']) ?>
            </div>

            <!-- Section Dokumentasi Tambahan (Muncul jika ada foto dokumentasi) -->
            <?php if (count($list_dok) > 0): ?>
                <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 32px 0 24px 0;">
                <h2>Dokumentasi Kegiatan</h2>
                <p style="font-size: 0.9rem; color: #64748b; margin-top: -8px;">Klik foto untuk memperbesar tampilan.</p>

                <div class="sudut-flex">
                    <?php foreach ($list_dok as $idx => $item): ?>
                        <div class="sudut-item" onclick="bukaLightbox(<?= $idx ?>)">
                            <img src="<?= htmlspecialchars($item['foto']) ?>" alt="Dokumentasi">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 28px 0;">
            <a href="/asramauinsi/pages/berita.php" class="btn-lihat-semua">&larr; Kembali ke Semua Berita</a>
        </article>
    <?php else: ?>
        <div class="content-box">
            <h2>Berita Tidak Ditemukan</h2>
            <p>Maaf, artikel berita yang kamu cari tidak tersedia atau telah dihapus.</p>
            <a href="/asramauinsi/pages/berita.php" class="btn-lihat-semua">&larr; Kembali ke Daftar Berita</a>
        </div>
    <?php endif; ?>
</main>

<!-- Modal Pop-up Lightbox -->
<div id="lightboxModal" class="lightbox-modal" onclick="tutupLightbox()">
    <button class="lb-close" onclick="tutupLightbox()" title="Tutup (ESC)">&times;</button>
    <button class="lb-nav lb-prev" onclick="geserFoto(-1, event)" title="Sebelumnya">&#10094;</button>
    <img id="lbImage" class="lightbox-img" src="" alt="" onclick="event.stopPropagation()">
    <div id="lbCaption" class="lightbox-caption" onclick="event.stopPropagation()"></div>
    <button class="lb-nav lb-next" onclick="geserFoto(1, event)" title="Berikutnya">&#10095;</button>
</div>

<script>
    const dataDok = <?= json_encode($list_dok); ?>;
    let indexAktif = 0;

    const modal = document.getElementById('lightboxModal');
    const lbImg = document.getElementById('lbImage');
    const lbCap = document.getElementById('lbCaption');

    function tampilkanFoto(idx) {
        if (dataDok.length === 0) return;
        if (idx < 0) indexAktif = dataDok.length - 1;
        else if (idx >= dataDok.length) indexAktif = 0;
        else indexAktif = idx;

        lbImg.style.opacity = '0.3';
        setTimeout(() => {
            lbImg.src = dataDok[indexAktif].foto;
            lbCap.textContent = (indexAktif + 1) + ' / ' + dataDok.length + ' — ' + dataDok[indexAktif].caption;
            lbImg.style.opacity = '1';
        }, 120);
    }

    function bukaLightbox(idx) {
        tampilkanFoto(idx);
        modal.classList.add('show');
    }

    function tutupLightbox() {
        modal.classList.remove('show');
    }

    function geserFoto(arah, event) {
        if (event) event.stopPropagation();
        tampilkanFoto(indexAktif + arah);
    }

    document.addEventListener('keydown', function(e) {
        if (!modal.classList.contains('show')) return;
        if (e.key === 'Escape') tutupLightbox();
        if (e.key === 'ArrowRight') geserFoto(1);
        if (e.key === 'ArrowLeft') geserFoto(-1);
    });
</script>

<?php include '../includes/footer.php'; ?>
