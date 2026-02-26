<?php
$kode_pelanggan = $_GET['kode_pelanggan'] ?? '';

// Cari dan hapus customer berdasarkan kode_pelanggan
if (isset($_SESSION['customers']) && !empty($kode_pelanggan)) {
    foreach ($_SESSION['customers'] as $index => $customer) {
        if ($customer['kode_pelanggan'] === $kode_pelanggan) {
            // Hapus customer dari array
            unset($_SESSION['customers'][$index]);
            
            // Re-index array agar tidak ada gap
            $_SESSION['customers'] = array_values($_SESSION['customers']);
            
            // Redirect setelah hapus
            header("Location: dashboard.php?page=listcustomer&group=customer");
            exit;
        }
    }
}

// Jika tidak ditemukan, tetap redirect
header("Location: dashboard.php?page=listcustomer&group=customer");
exit;
?>