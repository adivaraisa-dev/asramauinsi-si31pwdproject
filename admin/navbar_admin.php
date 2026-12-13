<nav class="admin-nav">
    <div class="admin-nav-top">
        <strong>Panel Admin Ma'had UINSI</strong>
        <button type="button" class="admin-toggle" id="adminToggle" aria-label="Buka Menu">&#9776;</button>
    </div>

    <div class="admin-links" id="adminLinks">
        <a href="dashboard.php">Dashboard</a>
        <a href="kategori.php">Kategori</a>
        <a href="berita.php">Berita</a>
        <a href="kelola-pengumuman.php">Pengumuman</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</nav>

<script>
    const adminToggle = document.getElementById('adminToggle');
    const adminLinks = document.getElementById('adminLinks');

    if (adminToggle && adminLinks) {
        adminToggle.addEventListener('click', function() {
            adminLinks.classList.toggle('show-admin-menu');
            this.innerHTML = adminLinks.classList.contains('show-admin-menu') ? '&times;' : '&#9776;';
        });
    }
</script>
