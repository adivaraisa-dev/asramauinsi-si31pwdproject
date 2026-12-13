
<?php
include 'includes/functions.php';
/** @var mysqli $conn */
include 'includes/head.php';
include 'includes/navbar.php';
// Mengambil 3 berita terbaru dari database untuk ditampilkan di halaman Home
$query_berita_home = mysqli_query($conn, "SELECT berita.*, kategori.nama_kategori 
                                          FROM berita 
                                          JOIN kategori ON berita.id_kategori = kategori.id_kategori 
                                          ORDER BY tanggal_berita DESC, id_berita DESC 
                                          LIMIT 3");
?>


<!-- Bagian banner -->
<section class="hero-banner">
    <div class="hero-container">
        <div class="hero-content">
            <span class="hero-subtitle">ASRAMA MA'HAD AL-JAMIA'AH UINSI</span>
            <h1 class="hero-title">Tempat tinggal yang nyaman, pembinaan karakter dan akhlak</h1>
            <p class="hero-description">Lingkungan asrama yang kondusif untuk mendukung kegiatan akademik, pengembangan diri, dan ukhuwah mahasiswa</p> 
            <div class="hero-buttons">
                <a href="/asramauinsi/pages/tentang/profil.php" class="btn-primary">Profil Asrama &rarr;</a>
                <a href="/asramauinsi/pages/berita.php" class="btn-outline">Berita Kegiatan</a>
            </div>
        </div>  
    </div>  
</section>

<main>
    <!-- 1. Sambutan / Pengenalan Ma'had -->
    <section class="home-introduction">
        <div class="intro-text">
            <span class="section-label">Selamat Datang di Website Pusat Asrama Mahasantri <br>Mahad al-Jami'ah UINSI</span>

            <h2>Ruang Bertumbuh, Belajar, dan Mengembangkan Diri</h2>

            <p>
                Asrama Mahasantri Mahad al-Jamiah merupakan fasilitas hunian mahasiswa yang disediakan oleh Universitas Islam Negeri Sultan Aji Muhammad Idris untuk mendukung kegiatan akademik dan pengembangan karakter mahasiswa. Asrama Putri UINSI menyediakan tempat tinggal yang nyaman dengan fasilitas yang mendukung, lingkungan yang aman, serta kegiatan yang membentuk kemandirian serta interaksi sosial mahasiswa selama masa studi dengan penguatan nilai-nilai Islam dan Qur'ani.
            </p>

            <p>
                Melalui website ini, pengunjung dapat mengenal profil
                Ma'had, lingkungan asrama putra dan putri, kegiatan,
                serta berbagai informasi dan pengumuman terbaru.
            </p>

            <a href="/asramauinsi/pages/tentang/profil.php" class="home-link">
                Mengenal Ma'had Lebih Dekat &rarr;
            </a>
        </div>

        <div class="intro-decoration">
            <div class="intro-image">
                <img src="/asramauinsi/assets/images/mahad-gedung.jpeg"
                     alt="Lingkungan Ma'had Al-Jami'ah UINSI Samarinda">
            </div>
            <span class="intro-caption">
                Ma'had Al-Jami'ah UINSI Samarinda
            </span>
        </div>
    </section>

    <!-- 2. Bagian Berita & Kegiatan Terbaru (Otomatis dari Database Admin) -->
    <section class="latest-news-section">
        <div class="section-header">
            <div>
                <span class="section-subtitle">KABAR MA'HAD</span>
                <h2 class="section-title">Berita & Kegiatan Terbaru</h2>
            </div>
            <a href="/asramauinsi/pages/berita.php" class="btn-lihat-semua">Lihat Semua Berita &rarr;</a>
        </div>

        <div class="news-grid">
            <?php if (mysqli_num_rows($query_berita_home) > 0): ?>
                <?php while ($b = mysqli_fetch_assoc($query_berita_home)): ?>
                    <a href="/asramauinsi/pages/detail-berita.php?id=<?= $b['id_berita'] ?>" class="news-card">
                        <div class="news-thumb">
                            <img src="/asramauinsi/assets/images/<?= htmlspecialchars($b['foto_berita']) ?>" alt="<?= htmlspecialchars($b['judul_berita']) ?>">
                        </div>
                        <div class="news-body">
                            <span class="news-date">📅 <?= date('d M Y', strtotime($b['tanggal_berita'])) ?> • <?= htmlspecialchars($b['nama_kategori']) ?></span>
                            <h3 class="news-headline"><?= htmlspecialchars($b['judul_berita']) ?></h3>
                            <span class="news-readmore">Baca selengkapnya &rarr;</span>
                        </div>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1 / -1; text-align: center; color: #64748b; padding: 20px;">
                    Belum ada berita terbaru.
                </p>
            <?php endif; ?>
        </div>
    </section>

    <!-- 3. Ringkasan Fasilitas / Lingkungan Asrama -->
    <section class="home-facilities">
        <div class="section-heading">
            <span class="section-label">LINGKUNGAN MA'HAD</span>
            <h2>Mengenal Lingkungan Asrama</h2>
            <p>
                Kenali informasi fasilitas dan lingkungan asrama
                putra maupun putri melalui halaman berikut.
            </p>
        </div>

        <div class="facility-container">
            <article class="facility-card">
                <div class="facility-icon">⌂</div>
                <h3>Asrama Putra</h3>
                <p>
                    Informasi mengenai lingkungan, fasilitas,
                    dan kehidupan di Asrama Putra.
                </p>
                <a href="/asramauinsi/pages/asrama/putra.php">
                    Lihat Informasi &rarr;
                </a>
            </article>

            <article class="facility-card">
                <div class="facility-icon">⌂</div>
                <h3>Asrama Putri</h3>
                <p>
                    Informasi mengenai lingkungan, fasilitas,
                    dan kehidupan di Asrama Putri.
                </p>
                <a href="/asramauinsi/pages/asrama/putri.php">
                    Lihat Informasi &rarr;
                </a>
            </article>

            <article class="facility-card">
                <div class="facility-icon">✧</div>
                <h3>Kegiatan Ma'had</h3>
                <p>
                    Kenali berbagai kegiatan dan aktivitas
                    pembinaan yang diselenggarakan di Ma'had.
                </p>
                <a href="/asramauinsi/pages/berita.php">
                    Lihat Kegiatan &rarr;
                </a>
            </article>

        </div>
    </section>



    <!-- 4. Informasi Pendaftaran -->
    <section class="home-registration">
        <div class="registration-content">
            <span class="section-label">INFORMASI PENDAFTARAN</span>

            <h2>Ingin Mengetahui Informasi Pendaftaran Ma'had?</h2>

            <p>
                Temukan informasi mengenai persyaratan, ketentuan,
                dan pengumuman pendaftaran melalui halaman informasi
                    Ma'had Al-Jami'ah.
            </p>

            <a href="/asramauinsi/pages/informasi.php"
               class="registration-button">
                Lihat Informasi Pendaftaran &rarr;
            </a>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
