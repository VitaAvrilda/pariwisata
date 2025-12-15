<?php
session_start();
include '../koneksi.php'; 

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $sql = "DELETE FROM wisata WHERE id_wisata = $id";
    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['message'] = "Wisata berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus wisata: " . mysqli_error($koneksi);
    }
}

header('Location: dashboard.php');
exit;
?>
