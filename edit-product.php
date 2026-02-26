<?php
$kode_barang   = $_GET['kode_barang'] ?? '';
$product_edit  = null;
$product_index = null;

if (isset($_SESSION['products'])) {
    foreach ($_SESSION['products'] as $index => $product) {
        if ($product['kode_barang'] === $kode_barang) {
            $product_edit  = $product;
            $product_index = $index;
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $product_index !== null) {
    $_SESSION['products'][$product_index] = [
        'kode_barang' => $product_edit['kode_barang'], // kode tidak boleh diubah
        'nama_barang' => trim($_POST['nama_barang'] ?? ''),
        'kategori'    => $_POST['kategori'] ?? '',
        'harga'       => (int)($_POST['harga'] ?? 0),
        'stok'        => (int)($_POST['stok'] ?? 0),
        'satuan'      => $_POST['satuan'] ?? '',
    ];

    header("Location: dashboard.php?page=listproducts&group=products");
    exit;
}
?>

<h2>Edit Produk</h2>
<style>
    .card {
        background: #ffffff; padding: 30px; border-radius: 10px;
        max-width: 720px; margin-left: 0;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }
    .card h3 { margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
    .form-group { margin-bottom: 15px; }
    label { display: block; font-weight: bold; margin-bottom: 6px; }
    select, input {
        width: 100%; background-color: white; padding: 10px;
        border-radius: 5px; border: 1px solid #ccc;
        font-size: 14px; box-sizing: border-box;
    }
    input[readonly] { background: #f3f4f6; color: #6b7280; cursor: not-allowed; }
    input:focus, select:focus { outline: none; border-color: #3498db; }
    .btn { padding: 10px 16px; border-radius: 5px; text-decoration: none; color: white; border: none; cursor: pointer; font-size: 14px; }
    .btn-tambah { background: #27ae60; }
    .btn-tambah:hover { background: #219150; }
    .btn-hapus { background: #c0392b; }
    .btn-hapus:hover { background: #a93226; }
</style>

<div class="card">
    <h3>Edit Produk</h3>

    <?php if ($product_edit): ?>
    <form method="post" action="dashboard.php?page=edit-product&group=products&kode_barang=<?php echo urlencode($kode_barang); ?>">
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" value="<?php echo htmlspecialchars($product_edit['kode_barang']); ?>" readonly>
        </div>
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" value="<?php echo htmlspecialchars($product_edit['nama_barang']); ?>" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach (['Elektronik','Pakaian','Makanan','Minuman','Alat Tulis'] as $kat): ?>
                <option value="<?php echo $kat; ?>" <?php echo ($product_edit['kategori'] == $kat) ? 'selected' : ''; ?>>
                    <?php echo $kat; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" value="<?php echo $product_edit['harga']; ?>" min="0" required>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" value="<?php echo $product_edit['stok']; ?>" min="0" required>
        </div>
        <div class="form-group">
            <label>Satuan</label>
            <select name="satuan" required>
                <option value="">-- Pilih Satuan --</option>
                <?php foreach (['pcs','box','kg','liter'] as $sat): ?>
                <option value="<?php echo $sat; ?>" <?php echo ($product_edit['satuan'] == $sat) ? 'selected' : ''; ?>>
                    <?php echo $sat; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" name="update" class="btn btn-tambah">Update</button>
        <a href="dashboard.php?page=listproducts&group=products" class="btn btn-hapus">Batal</a>
    </form>
    <?php else: ?>
    <p style="color:#e74c3c;">Produk tidak ditemukan!</p>
    <a href="dashboard.php?page=listproducts&group=products" class="btn btn-hapus">Kembali</a>
    <?php endif; ?>
</div>