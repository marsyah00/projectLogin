<?php
// delete-transaksi.php
// Di-include oleh dashboard.php → pages/Transaksi/delete-transaksi.php

$id = $_GET['id'] ?? '';

// Cari dan hapus transaksi berdasarkan ID
if (isset($_SESSION['transaksi']) && !empty($id)) {
    foreach ($_SESSION['transaksi'] as $index => $row) {
        if ($row['id'] === $id) {
            unset($_SESSION['transaksi'][$index]);

            // Re-index array agar tidak ada gap
            $_SESSION['transaksi'] = array_values($_SESSION['transaksi']);
            break;
        }
    }
}

// Redirect kembali ke halaman penjualan
header("Location: dashboard.php?page=penjualan&group=Transaksi");
exit;