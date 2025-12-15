<?php
session_start();
include "koneksi.php";

header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'not_logged_in']);
    exit;
}

$id_user = intval($_SESSION['user_id']);

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'no_id']);
    exit;
}

$id_wisata = intval($_GET['id']);

$cek = mysqli_query($koneksi, 
    "SELECT * FROM favorit WHERE id_users = '$id_user' AND id_wisata = '$id_wisata' LIMIT 1"
);

if (mysqli_num_rows($cek) > 0) {
    mysqli_query($koneksi, 
        "DELETE FROM favorit WHERE id_users = '$id_user' AND id_wisata = '$id_wisata'"
    );

    echo json_encode(['status' => 'removed']);
} else {
    mysqli_query($koneksi, 
        "INSERT INTO favorit (id_users, id_wisata, created_at) 
         VALUES ('$id_user', '$id_wisata', NOW())"
    );

    echo json_encode(['status' => 'added']);
}
?>
