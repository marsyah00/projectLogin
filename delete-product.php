<?php
$kode_barang = $_GET['kode_barang'] ?? '';

// Cari dan hapus produk berdasarkan kode_barang
if (isset($_SESSION['products']) && !empty($kode_barang)) {
    foreach ($_SESSION['products'] as $index => $product) {
        if ($product['kode_barang'] === $kode_barang) {
            // Hapus produk dari array
            unset($_SESSION['products'][$index]);
            
            // Re-index array agar tidak ada gap
            $_SESSION['products'] = array_values($_SESSION['products']);
            
            // Redirect setelah hapus
            header("Location: dashboard.php?page=listproducts&group=products");
            exit;
        }
    }
}

// Jika tidak ditemukan, tetap redirect
header("Location: dashboard.php?page=listproducts&group=products");
exit;
?>