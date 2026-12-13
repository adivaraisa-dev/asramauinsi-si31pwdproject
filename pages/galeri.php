<?php
include '../includes/functions.php';
/** @var mysqli $conn */
include '../includes/head.php';
include '../includes/navbar.php';

// Menggabungkan foto utama dari tabel berita + foto tambahan dari tabel dokumentasi_berita (seperti tab Media di Twitter/X)
$query_media = mysqli_query($conn, "
    SELECT foto_berita AS foto, judul_berita AS judul, tanggal_berita AS tanggal, id_berita 
    FROM berita
    UNION ALL
    SELECT d.foto_dok AS foto, b.judul_berita AS judul, b.tanggal_berita AS tanggal, b.id_berita 
    FROM dokumentasi_berita d
    JOIN berita b ON d.id_berita = b.id_berita
    ORDER BY tanggal DESC, id_berita DESC
");

$semua_media = [];
while ($row = mysqli_fetch_assoc($query_media)) {
    $semua_media[] = [
        'foto'    => '/asramauinsi/assets/images/' . $row['foto'],
        'caption' => $row['judul'] . ' (' . date('d M Y', strtotime($row['tanggal'])) . ')'
    ];
}
?>

<div class="page-banner">
    <span>DOKUMENTASI VISUAL</span>
    <h1>Galeri Kegiatan Ma'had</h1>
    <p>Kumpulan dokumentasi foto kegiatan, acara, dan aktivitas mahasantri Ma'had Al-Jami'ah UINSI Samarinda.</p>
</div>

<main class="inner-container">
    <!-- <section class="content-box"> -->
        <h2>Media & Dokumentasi</h2>
        <br>
        <p style="font-size: 0.92rem; color: #64748b; margin-top: -8px;">Klik pada foto untuk memperbesar tampilan.</p>

        <?php if (count($semua_media) > 0): ?>
            <div class="sudut-flex">
                <?php foreach ($semua_media as $idx => $item): ?>
                    <div class="sudut-item" onclick="bukaLightbox(<?= $idx ?>)">
                        <img src="<?= htmlspecialchars($item['foto']) ?>" alt="<?= htmlspecialchars($item['caption']) ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="text-align: center; color: #64748b; padding: 30px;">
                Belum ada foto dokumentasi. Foto akan otomatis muncul di sini setiap kali Admin mempublikasikan berita atau dokumentasi kegiatan.
            </p>
        <?php endif; ?>
    <!-- </section> -->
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
    const dataGaleri = <?= json_encode($semua_media); ?>;
    let indexAktif = 0;

    const modal = document.getElementById('lightboxModal');
    const lbImg = document.getElementById('lbImage');
    const lbCap = document.getElementById('lbCaption');

    function tampilkanFoto(idx) {
        if (dataGaleri.length === 0) return;
        if (idx < 0) indexAktif = dataGaleri.length - 1;
        else if (idx >= dataGaleri.length) indexAktif = 0;
        else indexAktif = idx;

        lbImg.style.opacity = '0.3';
        setTimeout(() => {
            lbImg.src = dataGaleri[indexAktif].foto;
            lbCap.textContent = (indexAktif + 1) + ' / ' + dataGaleri.length + ' — ' + dataGaleri[indexAktif].caption;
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
