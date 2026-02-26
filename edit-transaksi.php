<?php
// edit-transaksi.php
// Di-include oleh dashboard.php → pages/Transaksi/edit-transaksi.php

$id = $_GET['id'] ?? '';
$trx_edit  = null;
$trx_index = null;

// Cari transaksi berdasarkan ID
if (isset($_SESSION['transaksi'])) {
    foreach ($_SESSION['transaksi'] as $index => $row) {
        if ($row['id'] === $id) {
            $trx_edit  = $row;
            $trx_index = $index;
            break;
        }
    }
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $trx_index !== null) {
    $nama  = trim($_POST['nama'] ?? '');
    $qty   = (int)($_POST['qty'] ?? 0);
    $harga = (int)($_POST['harga'] ?? 0);

    $_SESSION['transaksi'][$trx_index] = [
        'id'    => $id,
        'nama'  => $nama,
        'qty'   => $qty,
        'harga' => $harga,
        'total' => $qty * $harga,
    ];

    header("Location: dashboard.php?page=penjualan&group=Transaksi");
    exit;
}
?>

<h2>Edit Transaksi</h2>

<style>
    .card {
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        max-width: 600px;
        margin-left: 0;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }

    .card h3 {
        margin-bottom: 20px;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
        color: #2c3e50;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        font-size: 14px;
        color: #374151;
    }

    .form-group input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.2s;
    }

    .form-group input:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52,152,219,0.15);
    }

    .form-group input[readonly] {
        background: #f3f4f6;
        color: #6b7280;
        cursor: not-allowed;
    }

    .btn {
        padding: 10px 18px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        color: white;
        display: inline-block;
        transition: background 0.2s;
    }

    .btn-simpan { background: #27ae60; }
    .btn-simpan:hover { background: #219150; }

    .btn-batal  { background: #c0392b; }
    .btn-batal:hover  { background: #a93226; }

    .btn-group { display: flex; gap: 10px; margin-top: 5px; }
</style>

<div class="card">
    <h3>Form Edit Transaksi</h3>

    <?php if ($trx_edit): ?>
    <form method="POST" action="dashboard.php?page=edit-transaksi&group=Transaksi&id=<?php echo $id; ?>">
        <div class="form-group">
            <label>ID Transaksi</label>
            <input type="text" value="<?php echo htmlspecialchars($id); ?>" readonly>
        </div>
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama"
                   value="<?php echo htmlspecialchars($trx_edit['nama']); ?>" required>
        </div>
        <div class="form-group">
            <label>Jumlah (Qty)</label>
            <input type="number" name="qty"
                   value="<?php echo $trx_edit['qty']; ?>" min="1" required>
        </div>
        <div class="form-group">
            <label>Harga Satuan (Rp)</label>
            <input type="number" name="harga"
                   value="<?php echo $trx_edit['harga']; ?>" min="1" required>
        </div>
        <div class="btn-group">
            <button type="submit" class="btn btn-simpan">💾 Update</button>
            <a href="dashboard.php?page=penjualan&group=Transaksi" class="btn btn-batal">✕ Batal</a>
        </div>
    </form>
    <?php else: ?>
        <p style="color:#e74c3c;">Transaksi tidak ditemukan!</p>
        <a href="dashboard.php?page=penjualan&group=Transaksi" class="btn btn-batal">← Kembali</a>
    <?php endif; ?>
</div>