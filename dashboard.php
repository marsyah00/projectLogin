<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// ── Tangani semua POST sebelum HTML dikirim ──────────────────
// Penting: header() redirect hanya bisa jalan sebelum output HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $page  = $_GET['page']  ?? '';
    $group = $_GET['group'] ?? '';
    $page  = preg_replace('/[^a-zA-Z0-9\-_]/', '', $page);
    $group = preg_replace('/[^a-zA-Z0-9\-_]/', '', $group);
    $file  = "pages/{$group}/{$page}.php";
    if (file_exists($file)) {
        include $file;
        exit; // file sudah handle redirect-nya sendiri
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Dashboard Sederhana</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f4f4;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: #2c3e50;
            color: white;
            position: fixed;
            top: 0; left: 0;
            overflow-y: auto;
        }

        .sidebar h2 {
            text-align: center;
            padding: 20px 0;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin: 0;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover { background: #34495e; }
        .sidebar a.active { background: #3498db; }

        .header {
            height: 60px;
            background: white;
            padding: 10px 20px;
            margin-left: 220px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            border-bottom: 1px solid #ddd;
        }

        .profile-btn {
            cursor: pointer;
            padding: 8px 15px;
            border-radius: 20px;
            background: #3498db;
            color: white;
        }

        .dropdown { position: relative; display: inline-block; }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background: white;
            min-width: 150px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            border-radius: 5px;
            z-index: 999;
        }

        .dropdown-content a {
            display: block;
            padding: 10px;
            text-decoration: none;
            color: #333;
        }

        .dropdown-content a:hover { background: #f0f0f0; }

        .content {
            margin-left: 220px;
            padding: 20px;
        }
    </style>
</head>

<body>

    <?php
    $cur_page  = $_GET['page']  ?? 'home';
    $cur_group = $_GET['group'] ?? '';
    ?>

    <div class="sidebar">
        <h2>Dashboard</h2>
        <a href="dashboard.php"
           class="<?php echo ($cur_page === 'home' || $cur_page === '') ? 'active' : ''; ?>">🏠 Home</a>
        <a href="dashboard.php?page=listproducts&group=products"
           class="<?php echo ($cur_page === 'listproducts' || $cur_page === 'tambah-product' || $cur_page === 'edit-product') ? 'active' : ''; ?>">📦 List Produk</a>
        <a href="dashboard.php?page=listpelanggan&group=customer"
           class="<?php echo ($cur_page === 'listpelanggan' || $cur_page === 'tambahpelanggan' || $cur_page === 'edit-customer') ? 'active' : ''; ?>">👥 Customer</a>
        <a href="dashboard.php?page=penjualan&group=Transaksi"
           class="<?php echo ($cur_page === 'penjualan' || $cur_page === 'edit-transaksi') ? 'active' : ''; ?>">🧾 Transaksi</a>
           <a href="dashboard.php?page=laporan&group=laporan"
           class="<?php echo ($cur_page === 'laporan' || $cur_page === 'laporan') ? 'active' : ''; ?>">🧾 laporan</a>
    </div>

    <div class="header">
        <div class="dropdown">
            <div class="profile-btn" onclick="toggleMenu()">
                👤 <?php echo htmlspecialchars($_SESSION['username']); ?> ▾
            </div>
            <div class="dropdown-content" id="profileMenu">
                <a href="dashboard.php?page=profile&group=profile">My Profile</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="content">
        <?php
        $page  = $_GET['page']  ?? 'home';
        $group = $_GET['group'] ?? '';
        $page  = preg_replace('/[^a-zA-Z0-9\-_]/', '', $page);
        $group = preg_replace('/[^a-zA-Z0-9\-_]/', '', $group);

        if ($page === 'home' || $page === '') {
            echo "<h2>Selamat datang, " . htmlspecialchars($_SESSION['username']) . "!</h2>";
            echo "<p>Pilih menu di sidebar untuk mulai.</p>";
        } else {
            $file = "pages/{$group}/{$page}.php";
            if (file_exists($file)) {
                include $file;
            } else {
                echo "<div style='background:#fff3cd;border:1px solid #ffc107;padding:16px;border-radius:8px;color:#856404;'>";
                echo "<strong>⚠️ Halaman tidak ditemukan!</strong><br>";
                echo "File yang dicari: <code>{$file}</code><br><br>";
                echo "Pastikan file sudah ada di folder yang benar.";
                echo "</div>";
            }
        }
        ?>
    </div>

    <script>
        function toggleMenu() {
            var menu = document.getElementById("profileMenu");
            menu.style.display = (menu.style.display === "block") ? "none" : "block";
        }
        window.onclick = function(event) {
            if (!event.target.matches('.profile-btn') && !event.target.closest('.profile-btn')) {
                document.getElementById("profileMenu").style.display = "none";
            }
        }
    </script>

</body>
</html>