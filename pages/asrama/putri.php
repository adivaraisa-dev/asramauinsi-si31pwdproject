<?php
include '../../includes/functions.php';
include '../../includes/head.php';
include '../../includes/navbar.php';

// DATA GALERI SUDUT GEDUNG ASRAMA PUTRI
// Tinggal tambah/ganti daftar array foto di bawah ini kapan saja
$galeri_putri = [
    [
        'foto' => '/asramauinsi/assets/images/banner-asrama.jpeg',
        'judul' => 'Tampak Depan Gedung Putri',
        'caption' => '' 
        // Area halaman depan utama Gedung Asrama Putri.
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-belakang.jpeg',
        'judul' => 'Tempat halte asrama putri',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-parkiran.jpeg',
        'judul' => 'Halaman Parkiran',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-parkiran2.jpeg',
        'judul' => 'Halaman parkiran',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-kmdepan.jpeg',
        'judul' => 'Area Kamar Mandi',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-wcdepan.jpeg',
        'judul' => 'Area Kamar Mandi',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-bak.jpeg',
        'judul' => 'Area Kamar Mandi',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-kmbelakang.jpeg',
        'judul' => 'Area Kamar Mandi 2',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-dapur.jpeg',
        'judul' => 'Dapur',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-jemuran.jpeg',
        'judul' => 'Area Jemuran',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-musholla.jpeg',
        'judul' => 'Aula Musholla',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-musholla2.jpeg',
        'judul' => 'Aula Musholla',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-musholla3.jpeg',
        'judul' => 'Aula Musholla',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-lorong1.jpeg',
        'judul' => 'Lorong Koridor',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-tangga.jpeg',
        'judul' => 'Lorong Koridor',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-lorong2.jpeg',
        'judul' => 'Lorong Koridor',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-lorong3.jpeg',
        'judul' => 'Lorong Koridor',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-kamar.jpeg',
        'judul' => 'Kamar Hunian Mahasantri Putri',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-kamar2.jpeg',
        'judul' => 'Kamar Hunian Mahasantri Putri',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-tamu.jpeg',
        'judul' => 'Ruang Tamu',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-view3.jpeg',
        'judul' => 'Lingkungan Sekitar',
        'caption' => ''
    ],
    [
        'foto' => '/asramauinsi/assets/images/aspuri-view2.jpeg',
        'judul' => 'Lingkungan Sekitar',
        'caption' => ''
    ]
];
?>

<div class="page-banner">
    <span>Pengenalan Lingkungan</span>
    <h1>Asrama Putri</h1>
    <p>Tempat tinggal aman, nyaman, dan islami bagi mahasantri putri Ma'had Al-Jami'ah UINSI Samarinda.</p>
</div>

<main class="inner-container">
    <!-- 1. Foto Utama Gedung -->
   
        <h2>Gedung Asrama Putri</h2><br>
        <img src="/asramauinsi/assets/images/banner-asrama.jpeg" alt="Gedung Asrama Putri UINSI" class="gedung-hero-img">
        <p style="text-align: center;">Asrama Putri (dormitory) berdiri tahun 2012, terdiri atas 3 lantai, total 20 kamar dengan daya tampung sebesar 150 orang (kapasitas maksimal 7 orang per kamar).
        Gedung Asrama Putri berada di lingkungan khusus yang terjaga privasi dan keamanannya 24 jam. Didampingi oleh pembimbing asrama dan para ustadzah.</p>
  

    <!-- 2. Flexbox Sudut-Sudut Gedung (Bisa Diklik Pop-up) -->
    <br>
    <section class="content-box">
        <h2>Sudut-Sudut Gedung Asrama</h2>
        <!-- <span>Klik pada salah satu foto untuk memperbesar tampilan dan melihat detail ruangan.</span> -->

        <div class="sudut-flex">
        
            <?php foreach ($galeri_putri as $index => $item): ?>
                <div class="sudut-item" onclick="bukaLightbox(<?= $index ?>)">
                    <img src="<?= $item['foto'] ?>" alt="<?= htmlspecialchars($item['judul']) ?>">
                    <!-- <div class="sudut-label">
                        <span><?= htmlspecialchars($item['judul']) ?></span>
                        <span style="color:#397540;">&#128269;</span>
                    </div> -->
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 3. Fasilitas Kamar & Asrama -->
    <section class="content-box">
        <h2>Fasilitas Kamar & Lingkungan</h2>
        <div class="fasilitas-grid">
            <div class="fasilitas-box">
                <div class="fasilitas-icon">&#128719;</div>
                <div class="fasilitas-info">
                    <h4>Tempat Tidur & Lemari</h4>
                    
                </div>
            </div>

            <div class="fasilitas-box">
                <div class="fasilitas-icon">&#127744;</div>
                <div class="fasilitas-info">
                    <h4>Kipas Angin & Ventilasi</h4>
                    
                </div>
            </div>

            <div class="fasilitas-box">
                <div class="fasilitas-icon">&#128246;</div>
                <div class="fasilitas-info">
                    <h4>Akses Wi-Fi Kampus</h4>
                    
                </div>
            </div>

            <div class="fasilitas-box">
                <div class="fasilitas-icon">&#128703;</div>
                <div class="fasilitas-info">
                    <h4>Kamar Mandi Bersih</h4>
                    
                </div>
            </div>

            <div class="fasilitas-box">
                <div class="fasilitas-icon">&#128085;</div>
                <div class="fasilitas-info">
                    <h4>Area Cuci & Jemuran Tertutup</h4>
                    
                </div>
            </div>

            <div class="fasilitas-box">
                <div class="fasilitas-icon">&#128737;</div>
                <div class="fasilitas-info">
                    <h4>Aula & Ruang Tamu</h4>
                    
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Jadwal Kegiatan Harian -->
    <section class="content-box">
        <h2>Jadwal Kegiatan Harian Asrama Putri</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Kegiatan Mahasantri</th>
                    <th>Hari</th>
                    <th width="0.25%">Waktu (WITA)</th>
                    <th width="25%">Tempat</th>
                    
                </tr>
            </thead>
            <tbody style="text-transform: capitalize;">
                <tr>
                    <td>Shalat subuh berjama'ah dan amalan Qs. al-waqi'ah</td>
                    <td>Senin-Ahad</td>
                    <td>04.30 – 05.30</td>
                    <td>Mushola / Khusus sabtu di Masjid</td>
                </tr>
                <tr>
                    <td>Shalat Maghrib berjama'ah dan rotibhul haddad</td>
                    <td>Senin-Ahad</td>
                    <td>18.00 – 19.00</td>
                    <td>Mushola</td>
                </tr>
                <tr>
                    <td>Shalat Isya berjama'ah dan amalan qs. Al-Mulk</td>
                    <td>Senin-Ahad</td>
                    <td>19.30 – 20.00</td>
                    <td>Mushola</td>
                </tr>
                <tr>
                    <td>Piket kebersihan harian</td>
                    <td>Senin-Sabtu</td>
                    <td>Pagi/Sore</td>
                    <td>Asrama</td>
                </tr><tr>
                    <td>ta'lim muta'alim</td>
                    <td>Ahad</td>
                    <td>20.00 – 21.30</td>
                    <td>Masjid</td>
                </tr><tr>
                    <td>Muhadhoroh</td>
                    <td>Senin</td>
                    <td>20.00 – 21.30</td>
                    <td>Gedung ma'had / musholla</td>
                </tr><tr>
                    <td>ta'lim fiqih</td>
                    <td>selasa</td>
                    <td>20.00 – 21.30</td>
                    <td>Musholla</td>
                </tr><tr>
                    <td>training language / mufrodat</td>
                    <td>Rabu-Jum'at</td>
                    <td>05.30 – 06.15</td>
                    <td>Musholla</td>
                </tr><tr>
                    <td>tahsin al-Qur'an</td>
                    <td>Rabu-Kamis</td>
                    <td>20.00 – 21.30</td>
                    <td>Asrama</td>
                </tr><tr>
                    <td>istigosah</td>
                    <td>kamis</td>
                    <td>18.45 – 19.20</td>
                    <td>Musholla</td>
                </tr><tr>
                    <td>ta'lim adab semester atas</td>
                    <td>Kamis</td>
                    <td>20.00 – 21.30</td>
                    <td>Musholla</td>
                </tr><tr>
                    <td>Tathbiq 'Amaly</td>
                    <td>Jum'at</td>
                    <td>07.30/09.00/15.30</td>
                    <td>gedung ma'had</td>
                </tr><tr>
                    <td>habsyi</td>
                    <td>jum'at</td>
                    <td>20.00 – 21.30</td>
                    <td>Musholla</td>
                </tr><tr>
                    <td>Tafsir Al-Qur'an</td>
                    <td>Sabtu</td>
                    <td>05.30 – 07.00</td>
                    <td>Masjid</td>
                </tr><tr>
                    <td>tajwid</td>
                    <td>Sabtu</td>
                    <td>05.30 – 07.00</td>
                    <td>Masjid</td>
                </tr><tr>
                    <td>Senam Sehat</td>
                    <td>Ahad</td>
                    <td>06.30 – 08.00</td>
                    <td>lapangan ma'had / asrama</td>
                </tr><tr>
                    <td>kerja bakti</td>
                    <td>Ahad</td>
                    <td>08.00 – 09.00</td>
                    <td>Asrama</td>
                </tr>
            </tbody>
        </table>
    </section>
</main>

<!-- Elemen HTML Modal Pop-up -->
<div id="lightboxModal" class="lightbox-modal" onclick="tutupLightbox()">
    <button class="lb-close" onclick="tutupLightbox()" title="Tutup (ESC)">&times;</button>
    <button class="lb-nav lb-prev" onclick="geserFoto(-1, event)" title="Sebelumnya">&#10094;</button>
    <img id="lbImage" class="lightbox-img" src="" alt="" onclick="event.stopPropagation()">
    <div id="lbCaption" class="lightbox-caption" onclick="event.stopPropagation()"></div>
    <button class="lb-nav lb-next" onclick="geserFoto(1, event)" title="Berikutnya">&#10095;</button>
</div>

<!-- JavaScript Pop-up Fade, Geser Klik, Panah Keyboard & ESC -->
<script>
    const dataGaleri = <?= json_encode($galeri_putri); ?>;
    let indexAktif = 0;

    const modal = document.getElementById('lightboxModal');
    const lbImg = document.getElementById('lbImage');
    const lbCap = document.getElementById('lbCaption');

    function tampilkanFoto(idx) {
        if (idx < 0) indexAktif = dataGaleri.length - 1;
        else if (idx >= dataGaleri.length) indexAktif = 0;
        else indexAktif = idx;

        lbImg.style.opacity = '0.3';
        setTimeout(() => {
            lbImg.src = dataGaleri[indexAktif].foto;
            lbCap.textContent = (indexAktif + 1) + ' / ' + dataGaleri.length + ' — ' + dataGaleri[indexAktif].judul + '' + dataGaleri[indexAktif].caption;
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

<?php include '../../includes/footer.php'; ?>
