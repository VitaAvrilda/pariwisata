<?php
session_start();
include "koneksi.php"; 

header('Content-Type: application/json');


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo json_encode(['error' => 'Invalid ID']);
    exit;
}

$sql = mysqli_query($koneksi, "SELECT * FROM wisata WHERE id_wisata = $id");

if (!$sql) {
    echo json_encode(['error' => 'Query error']);
    exit;
}

$wisata = mysqli_fetch_assoc($sql);

if ($wisata) {

    $wisata['gambar'] = "img/" . $wisata['gambar'];

    echo json_encode($wisata);
} else {
    echo json_encode(['error' => 'Wisata tidak ditemukan']);
}
?>
