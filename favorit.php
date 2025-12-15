<?php
session_start();
include "koneksi.php";

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Guest";

// Ambil data favorit user
$sql = "SELECT w.*, k.nama_kategori 
        FROM favorit f
        JOIN wisata w ON f.id_wisata = w.id_wisata
        LEFT JOIN kategori k ON w.id_kategori = k.id_kategori
        WHERE f.id_users = '$user_id'
        ORDER BY f.created_at DESC";

$query = mysqli_query($koneksi, $sql);

$favorites = [];

$favorite_ids = [];

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $favorites[] = $row;            
        $favorite_ids[] = $row['id_wisata']; 
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tempat Wisata Favorite Saya</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background-color:#0f1419;color:#fff}
        header{background-color:#1a1f2e;padding:15px 30px;display:flex;justify-content:space-between;align-items:center}
        .header-title{font-size:18px;font-weight:700}
        .header-icons{display:flex;gap:20px;align-items:center}
        .header-icons a{color:#fff;text-decoration:none;display:flex;align-items:center;justify-content:center}
        .header-icons svg{width:24px;height:24px;cursor:pointer;transition:color .3s;stroke:currentColor;fill:none;stroke-width:2}
        .header-icons a:hover svg{color:#7C9FD8}
        .container{padding:60px 30px;max-width:1200px;margin:0 auto}
        .page-title{text-align:center;font-size:32px;margin-bottom:40px;color:#7C9FD8;font-weight:700}
        .card-container{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:24px}
        .card{background-color:#1a1f2e;border-radius:12px;overflow:hidden;transition:transform .3s}
        .card:hover{transform:translateY(-5px)}
        .card-image{width:100%;height:200px;object-fit:cover}
        .card-content{padding:20px}
        .card-title{font-size:18px;font-weight:700;margin-bottom:8px}
        .card-location{font-size:12px;color:#999;margin-bottom:12px}
        .card-description{font-size:13px;color:#ccc;line-height:1.5;margin-bottom:15px}
        .card-footer{display:flex;justify-content:space-between;align-items:center}
        .card-btn{background-color:#1a1f2e;color:#fff;border:1px solid #7C9FD8;padding:8px 16px;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer}
        .card-btn:hover{background-color:#7C9FD8;color:#0f1419}
        .card-heart{width:20px;height:20px;stroke:#e25555;stroke-width:2;fill:#e25555;cursor:pointer;transition:.3s}
        .empty-message{text-align:center;color:#999;font-size:18px;margin-top:60px}
        .empty-message a{color:#7C9FD8;text-decoration:none;font-weight:600}
        .empty-message a:hover{text-decoration:underline}
        .popup-overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.7);display:none;justify-content:center;align-items:center;z-index:9999}
        .popup-box{width:90%;max-width:450px;background:#1a1f2e;border-radius:12px;padding:20px;border:1px solid #7C9FD8}
        .popup-img{width:100%;height:250px;object-fit:cover;border-radius:10px;margin-bottom:15px}
        .popup-title{font-size:22px;font-weight:700;margin-bottom:5px;color:#7C9FD8}
        .popup-location{font-size:13px;color:#bbb;margin-bottom:10px}
        .popup-desc{font-size:14px;color:#ccc;line-height:1.6;margin-bottom:20px}
        .popup-close{width:100%;padding:10px;border:none;border-radius:8px;background:#7C9FD8;color:#0f1419;font-weight:700;cursor:pointer}
        .notif-fav{position:fixed;top:20px;left:50%;transform:translateX(-50%);background:#1a1f2e;border:1px solid #7C9FD8;padding:12px 20px;border-radius:8px;font-size:14px;font-weight:600;color:#7C9FD8;display:none;z-index:999999}
    </style>
</head>
<body>
    <header>
        <div class="header-title">Tempat Wisata Favorite Saya</div>
        <div class="header-icons">
            <a href="profile.php" title="Profile">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#7C9FD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M4 21v-2a4 4 0 0 1 3-3.87"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </a>
            <a href="home.php">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
            </a>
            <a href="logout.php">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </a>
        </div>
    </header>

    <div class="container">
        <h1 class="page-title">Tempat Wisata Favorite Saya</h1>

        <?php if (count($favorites) > 0): ?>
            <div class="card-container">
                <?php foreach ($favorites as $wisata): ?>
                    <div class="card">
                        <img src="img/<?php echo $wisata['gambar']; ?>" 
                             alt="<?php echo $wisata['nama_wisata']; ?>" 
                             class="card-image">

                        <div class="card-content">
                            <div class="card-title"><?php echo $wisata['nama_wisata']; ?></div>
                            <div class="card-location"><?php echo $wisata['lokasi']; ?></div>
                            
                            <div class="card-description">
                                <?php echo substr($wisata['deskripsi'], 0, 100) . '...'; ?>
                            </div>

                            <div class="card-footer">
                                <button class="card-btn" onclick="showDetail(<?php echo $wisata['id_wisata']; ?>)">Detail</button>
                                <svg class="card-heart"
                                     onclick="toggleFavorite(<?php echo $wisata['id_wisata']; ?>, this)"
                                     xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-message">
                <p>Anda belum memiliki tempat wisata favorit.</p>
                <p style="margin-top:15px;"><a href="home.php">Mulai tambahkan sekarang!</a></p>
            </div>
        <?php endif; ?>
    </div>

<script>
function toggleFavorite(id, element) {
    fetch("toggle_favorit.php?id=" + id)
        .then(r => r.json())
        .then(data => {
            if (data.status === "removed") {
                alert("Dihapus dari favorit!");
                location.reload();
            }
        });
}

function showDetail(id) {
    fetch("get_detail.php?id=" + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById("popupImg").src = data.gambar;
            document.getElementById("popupTitle").textContent = data.nama_wisata;
            document.getElementById("popupLocation").textContent = data.lokasi;
            document.getElementById("popupDesc").textContent = data.deskripsi;

            document.getElementById("popupOverlay").style.display = "flex";
        });
}

function closePopup() {
    document.getElementById("popupOverlay").style.display = "none";
}

document.getElementById("popupOverlay").addEventListener("click", function(e) {
    if (e.target === this) {
        closePopup();
    }
});

function toggleFavorite(id, element) {
    fetch("toggle_favorit.php?id=" + id)
        .then(r => r.json())
        .then(data => {
            if (data.status === "removed") {
                alert("Dihapus dari favorit!");
                location.reload();
            }
        });
}
</script>

<div class="popup-overlay" id="popupOverlay">
    <div class="popup-box">
        <img src="" alt="" class="popup-img" id="popupImg">
        <div class="popup-title" id="popupTitle"></div>
        <div class="popup-location" id="popupLocation"></div>
        <div class="popup-desc" id="popupDesc"></div>
        <button class="popup-close" onclick="closePopup()">Tutup</button>
    </div>
</div>

</body>
</html>
