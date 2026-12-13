<header class="site-header">
    <div class="header-container">
        <!-- Bagian Kiri: 2 Logo + Garis Pemisah + Judul -->
        <div class="header-left">
            <div class="logo-container">
                <a href="/asramauinsi/index.php">
                    <img src="/asramauinsi/assets/images/Logo-UIN-Samarinda.png" alt="Logo UINSI">
                </a>
                <!-- Class khusus agar kotak putih logo Ma'had terlihat rapi -->
                <img src="/asramauinsi/assets/images/logo-mahad.jpg" alt="Logo Ma'had" class="logo-mahad">
            </div>

            <div class="header-divider"></div>

            <div class="header-title">
                <span class="sub-instansi">Website Pusat Informasi</span>
                <h1>Asrama Mahasantri Ma'had Al-Jami'ah<br>UINSI Samarinda</h1>
            </div>
        </div>

        <!-- Bagian Kanan: Info Kampus (Mengisi area kanan yang kosong) -->
        <div class="header-right">
            <div class="campus-badge">
                <span class="badge-title">Kampus II UINSI Samarinda</span>
                <span class="badge-sub">Jl. H.A.M. Rifaddin, Loa Janan Ilir</span>
            </div>
        </div>
    </div>
</header>

<nav class="main-nav" style="position: sticky; top: 0;">
    <!-- Bar Tombol Toggle (Otomatis muncul hanya di layar HP/Tablet) -->
    <div class="mobile-nav-header">
        <span class="mobile-nav-title">Menu</span>
        <button type="button" class="menu-toggle" id="menuToggle" aria-label="Buka Menu">&#9776;</button>
    </div>

    <ul id="navMenu">
        <li>
            <a href="/asramauinsi/index.php">Beranda</a>
        </li>

        <li class="dropdown">
            <a href="#" class="dropdown-btn">Tentang Kami ▾</a>
            <ul class="dropdown-content">
                <li><a href="/asramauinsi/pages/tentang/profil.php">Profil</a></li>
                <li><a href="/asramauinsi/pages/tentang/struktur.php">Struktur Kepengurusan</a></li>
            </ul>
        </li>

        <li class="dropdown">
            <a href="#" class="dropdown-btn">Asrama ▾</a>
            <ul class="dropdown-content">
                <li><a href="/asramauinsi/pages/asrama/putra.php">Asrama Putra</a></li>
                <li><a href="/asramauinsi/pages/asrama/putri.php">Asrama Putri</a></li>
            </ul>
        </li>

        <li><a href="/asramauinsi/pages/berita.php">Berita & Kegiatan</a></li>
        <li><a href="/asramauinsi/pages/informasi.php">Informasi & Pengumuman</a></li>
        <li><a href="/asramauinsi/pages/galeri.php">Galeri</a></li>
        <li><a href="/asramauinsi/pages/kontak.php">Kontak</a></li>
    </ul>
</nav>

<!-- Script untuk buka-tutup menu & dropdown di layar HP -->
<script>
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('show-menu');
            this.innerHTML = navMenu.classList.contains('show-menu') ? '&times;' : '&#9776;';
        });
    }

    document.querySelectorAll('.dropdown-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (window.innerWidth <= 900) {
                e.preventDefault();
                this.parentElement.classList.toggle('open-dropdown');
            }
        });
    });
</script>
