<?php
include '../includes/functions.php';
/** @var mysqli $conn */
include '../includes/head.php';
include '../includes/navbar.php';

$query_pengumuman = mysqli_query($conn, "SELECT * FROM pengumuman WHERE status = 'Aktif' ORDER BY tanggal DESC, id DESC");
?>

<div class="page-banner">
    <span>PANDUAN & KETENTUAN</span>
    <h1>Informasi & Pengumuman</h1>
    <p>Petunjuk pendaftaran penghuni baru, tata tertib kehidupan asrama, jadwal kegiatan harian, serta pengumuman resmi.</p>
</div>

<main class="inner-container">

    <!-- Pengumuman Dinamis dari Admin -->
    <?php if (mysqli_num_rows($query_pengumuman) > 0): ?>
        <?php while ($p = mysqli_fetch_assoc($query_pengumuman)): ?>
            <div class="alert-pengumuman">
                <small style="color:#854d0e; font-weight:bold;">Diterbitkan: <?= date('d M Y', strtotime($p['tanggal'])) ?></small>
                <h3>&#128226; <?= htmlspecialchars($p['judul']) ?></h3>
                <p style="margin:0; white-space: pre-line;"><?= htmlspecialchars($p['isi']) ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert-pengumuman">
            <h3>&#128226; Belum Ada Pengumuman Terbaru</h3>
            <p style="margin:0;">Informasi penerimaan mahasantri dan jadwal kegiatan rutin dapat dilihat pada panduan di bawah ini.</p>
        </div>
    <?php endif; ?> 

    <!-- Pengumuman Penting -->
    <div class="alert-pengumuman">
        <h3>&#128226; Pengumuman Penting: Pembukaan Pendaftaran Mahasantri Baru TA 2026/2027</h3>
        <p style="margin:0;">Pendaftaran calon penghuni Asrama Putra dan Putri gelombang I dibuka mulai tanggal <strong>1 – 20 Juli 2026</strong>. Calon peserta wajib menyiapkan berkas surat keterangan lulus UINSI dan surat izin orang tua.</p>
    </div>

    <!-- Informasi Penerimaan & Prosedur Pendaftaran -->
    <div class="grid-2">
        <section class="content-box" style="margin-bottom:0;">
            <h2>Informasi Penerimaan Penghuni</h2>
            <ul>
                <li>Terbuka bagi mahasiswa aktif UINSI Samarinda (diutamakan semester 1 & 2).</li>
                <li>Sehat jasmani dan rohani serta bersedia mengikuti seluruh program pembinaan Ma'had.</li>
                <li>Lulus seleksi wawancara dan tes kemampuan dasar membaca Al-Qur'an.</li>
                <li>Kuota kamar disesuaikan dengan kapasitas gedung Asrama Putra dan Putri.</li>
            </ul>
        </section>

        <section class="content-box" style="margin-bottom:0;">
            <h2>Prosedur Pendaftaran</h2>
            <ol>
                <li>Mengisi formulir pendaftaran melalui sekretariat Ma'had atau portal resmi kampus.</li>
                <li>Mengumpulkan fotokopi KTM/bukti registrasi mahasiswa, KTP, dan pas foto 3x4.</li>
                <li>Mengikuti jadwal tes penempatan (*placement test*) baca Al-Qur'an.</li>
                <li>Melakukan daftar ulang dan penandatanganan surat pernyataan kesanggupan tata tertib.</li>
            </ol>
        </section>
    </div>

    <!-- Jadwal Kegiatan Rutin -->
    

    <!-- Tata Tertib Asrama -->
    <section class="content-box">
        <h2>Tata Tertib Umum Asrama</h2>
        <ul>
            <li>Wajib menjaga kebersihan, ketertiban, dan keamanan kamar maupun fasilitas umum.</li>
            <li>Wajib berpakaian sopan dan menutup aurat sesuai syariat Islam di lingkungan asrama.</li>
            <li>Batas waktu kembali ke asrama maksimal pukul <strong>21.30 WITA</strong> (kecuali ada izin resmi pengurus).</li>
            <li>Dilarang membawa barang elektronik berdaya listrik tinggi tanpa izin, senjata tajam, atau benda terlarang lainnya.</li>
            <li>Tamu keluarga hanya diperbolehkan berkunjung di ruang tamu pada jam yang telah ditentukan.</li>
        </ul>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
