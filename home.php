<?php
session_start();
include 'koneksi.php';

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Guest";

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

$query = "SELECT w.*, k.nama_kategori 
          FROM wisata w 
          LEFT JOIN kategori k ON w.id_kategori = k.id_kategori 
          WHERE 1=1";

if (!empty($search)) {
    $search = mysqli_real_escape_string($koneksi, $search);
    $query .= " AND w.nama_wisata LIKE '%$search%'";
}

if (!empty($kategori)) {
    $kategori = mysqli_real_escape_string($koneksi, $kategori);
    $query .= " AND k.nama_kategori = '$kategori'";
}

$result = mysqli_query($koneksi, $query);
$wisata_list = mysqli_fetch_all($result, MYSQLI_ASSOC);

$kategori_q = mysqli_query($koneksi, "SELECT * FROM kategori");
$kategori_list = mysqli_fetch_all($kategori_q, MYSQLI_ASSOC);


$fav_q = mysqli_query($koneksi, "SELECT id_wisata FROM favorit WHERE id_users = '$user_id'");
$favorites = [];

while ($row = mysqli_fetch_assoc($fav_q)) {
    $favorites[] = $row['id_wisata'];
}

?>
<script>
const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
</script>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Pariwisata Indonesia</title>
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html, body {
    margin: 0;
    padding: 0;
    height: 100%;
    overflow-x: hidden;
    overflow-y: auto; 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #0f1419;
    color: #fff;
}

body {
    display: flex;
    flex-direction: column;
    min-height: 100vh; 
}

.main-wrapper {
    flex: 1 0 auto; 
}

header {
    background-color: #1a1f2e;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-title {
    font-size: 18px;
    font-weight: 700;
}

.header-icons {
    display: flex;
    gap: 20px;
}

.header-icons a {
    color: #fff;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icons i {
    width: 24px;
    height: 24px;
    cursor: pointer;
    transition: color 0.3s;
}

.header-icons a:hover i {
    color: #7C9FD8;
}

/* Hero Section */
.hero {
    height: 500px;
    background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url(img/hero.jpg) center/cover;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    gap: 30px;
}

.hero-content h1 {
    font-size: 48px;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.hero-content p {
    font-size: 20px;
    font-weight: 500;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
}

/* Search */
.search-container {
    display: flex;
    align-items: center;
    gap: 10px;
    background-color: rgba(255,255,255,0.95);
    border-radius: 8px;
    padding: 10px 15px;
    width: 90%;
    max-width: 400px;
}

.search-container svg {
    width: 20px;
    height: 20px;
    stroke: #666;
    stroke-width: 2;
    fill: none;
}

.search-container input {
    border: none;
    outline: none;
    background: transparent;
    width: 100%;
    font-size: 14px;
    color: #333;
}

.search-container input::placeholder {
    color: #999;
}

/* Category Buttons */
.category-buttons {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
}

.category-btn {
    background-color: #9b8dd8;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.category-btn:hover {
    background-color: #8b7dd8;
}

.category-btn.active {
    background-color: #7C9FD8;
}

/* Destinasi */
.destinasi {
    padding: 60px 30px;
    background-color: #0f1419;
}

.destinasi h3 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 40px;
    color: #7C9FD8;
    font-weight: 700;
}

/* Card Container */
.card-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
    max-width: 1000px;
    margin: 0 auto;
}

.card {
    background-color: #1a1f2e;
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

.card-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.card-content {
    padding: 20px;
}

.card-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 8px;
}

.card-location {
    font-size: 12px;
    color: #999;
    margin-bottom: 12px;
}

.card-description {
    font-size: 13px;
    color: #ccc;
    line-height: 1.5;
    margin-bottom: 15px;
}

.card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-btn {
    background-color: #1a1f2e;
    color: #fff;
    border: 1px solid #7C9FD8;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.card-btn:hover {
    background-color: #7C9FD8;
    color: #0f1419;
}

.card-heart {
    width: 20px;
    height: 20px;
    stroke: #e25555;
    stroke-width: 2;
    fill: none;
    cursor: pointer;
    transition: 0.3s;
}

.card-heart.active {
    fill: #e25555;
}

/* Footer */
.credit {
    background-color: #1a1f2e;
    text-align: center;
    padding: 20px;
    color: #ccc;
    font-size: 14px;
    border-top: 1px solid #2a3142;
    margin-top: auto; /* footer tetap di bawah */
}

.credit p span {
    color: #7C9FD8;
    font-weight: 600;
}

@media(max-width:768px) {
    .card-container {
        grid-template-columns: 1fr;
    }
}

/* Popup */
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.popup-box {
    width: 90%;
    max-width: 450px;
    background: #1a1f2e;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #7C9FD8;
}

.popup-img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 15px;
}

.popup-title {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 5px;
    color: #7C9FD8;
}

.popup-location {
    font-size: 13px;
    color: #bbb;
    margin-bottom: 10px;
}

.popup-desc {
    font-size: 14px;
    color: #ccc;
    line-height: 1.6;
    margin-bottom: 20px;
}

.popup-close {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 8px;
    background: #7C9FD8;
    color: #0f1419;
    font-weight: 700;
    cursor: pointer;
}

.notif-fav {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: #1a1f2e;
    border: 1px solid #7C9FD8;
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #7C9FD8;
    display: none;
    z-index: 999999;
}

.no-result {
    text-align: center;
    color: #999;
    font-size: 18px;
    margin-top: 40px;
}

    </style>
    <script>
    const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
</script>

</head>
<body>
    <header>
        <div class="header-title">Info Pariwisata Indonesia</div>
        <div class="header-icons">
            <a href="profile.php" title="Profile">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#7C9FD8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M4 21v-2a4 4 0 0 1 3-3.87"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </a>
            <a href="favorit.php" title="Favorit Saya">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </a>
            <a href="logout.php" title="Logout">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </a>
        </div>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Info Pariwisata Indonesia</h1>
            <p>Temukan destinasi wisata terbaik di Indonesia</p>
        </div>
        <form method="GET" class="search-container">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input type="text" name="search" placeholder="Cari destinasi wisata..." value="<?php echo htmlspecialchars($search); ?>">
        </form>
        <div class="category-buttons">
            <a href="home.php" class="category-btn <?php echo empty($kategori) ? 'active' : ''; ?>">Semua</a>
            <?php foreach ($kategori_list as $kat): ?>
                <a href="?kategori=<?php echo urlencode($kat['nama_kategori']); ?>" 
                   class="category-btn <?php echo $kategori == $kat['nama_kategori'] ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="destinasi">
        <h3>Destinasi Wisata</h3>
        <?php if (count($wisata_list) > 0): ?>
            <div class="card-container">
                <?php foreach ($wisata_list as $wisata): ?>
                    <div class="card">
                        <img src="img/<?php echo htmlspecialchars($wisata['gambar']); ?>" 
                             alt="<?php echo htmlspecialchars($wisata['nama_wisata']); ?>" 
                             class="card-image">
                        <div class="card-content">
                            <div class="card-title"><?php echo htmlspecialchars($wisata['nama_wisata']); ?></div>
                            <div class="card-location"><?php echo htmlspecialchars($wisata['lokasi']); ?></div>
                            <div class="card-description">
                                <?php echo htmlspecialchars(substr($wisata['deskripsi'], 0, 100)) . '...'; ?>
                            </div>
                            <div class="card-footer">
                                <button class="card-btn" onclick="showDetail(<?php echo $wisata['id_wisata']; ?>)">Detail</button>
                                <svg class="card-heart <?php echo in_array($wisata['id_wisata'], $favorites) ? 'active' : ''; ?>" 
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
            <div class="no-result">Wisata tidak ditemukan</div>
        <?php endif; ?>
    </section>

    <div class="credit">
        <p>© 2025 <span>Info Pariwisata Indonesia</span>. All Rights Reserved.</p>
    </div>

    <div class="popup-overlay" id="popupOverlay">
        <div class="popup-box">
            <img src="" alt="" class="popup-img" id="popupImg">
            <div class="popup-title" id="popupTitle"></div>
            <div class="popup-location" id="popupLocation"></div>
            <div class="popup-desc" id="popupDesc"></div>
            <button class="popup-close" onclick="closePopup()">Tutup</button>
        </div>
    </div>

    <div class="notif-fav" id="notifFav"></div>

    <script>
        function showDetail(id) {
            fetch('get_detail.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('popupImg').src = data.gambar;
                    document.getElementById('popupTitle').textContent = data.nama_wisata;
                    document.getElementById('popupLocation').textContent = data.lokasi;
                    document.getElementById('popupDesc').textContent = data.deskripsi;
                    document.getElementById('popupOverlay').style.display = 'flex';
                });
        }

        function closePopup() {
            document.getElementById('popupOverlay').style.display = 'none';
        }

        function toggleFavorite(id, element) {

    if (!isLoggedIn) {
        alert("Silakan login terlebih dahulu untuk menambahkan favorit.");
        window.location.href = "login.php";
        return;
    }

    fetch('toggle_favorit.php?id=' + id)
        .then(response => response.json())
        .then(data => {

            if (data.status === 'not_logged_in') {
                alert("Silakan login terlebih dahulu.");
                window.location.href = "login.php";
                return;
            }

            if (data.status === 'added') {
                element.classList.add('active');
                showNotif('Ditambahkan ke favorit!');
            } else if (data.status === 'removed') {
                element.classList.remove('active');
                showNotif('Dihapus dari favorit!');
            }
        });
}


        function showNotif(message) {
            const notif = document.getElementById('notifFav');
            notif.textContent = message;
            notif.style.display = 'block';
            setTimeout(() => {
                notif.style.display = 'none';
            }, 2000);
        }

        document.getElementById('popupOverlay').addEventListener('click', function(e) {
            if (e.target === this) {
                closePopup();
            }
        });
    </script>
</body>
</html>