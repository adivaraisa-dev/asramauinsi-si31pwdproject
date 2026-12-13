<?php
include '../includes/functions.php';
/** @var mysqli $conn */

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = $id");
header("Location: kategori.php");
exit();
?>
