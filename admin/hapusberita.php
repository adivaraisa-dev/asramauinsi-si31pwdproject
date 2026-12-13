<?php
include '../includes/functions.php';
/** @var mysqli $conn */

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto_berita FROM berita WHERE id_berita = $id"));

// Hapus juga file fotonya dari folder images agar tidak menumpuk
if (!empty($data['foto_berita']) && file_exists("../assets/images/" . $data['foto_berita'])) {
    unlink("../assets/images/" . $data['foto_berita']);
}

mysqli_query($conn, "DELETE FROM berita WHERE id_berita = $id");
header("Location: berita.php");
exit();
?>
