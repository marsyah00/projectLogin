<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['products'])) {
        $_SESSION['products'] = [];
    }

    $_SESSION['products'][] = [
        'kode_barang' => trim($_POST['kode_barang'] ?? ''),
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

<h2>Tambah Produk</h2>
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
    input:focus, select:focus { outline: none; border-color: #3498db; }
    .btn { padding: 10px 16px; border-radius: 5px; text-decoration: none; color: white; border: none; cursor: pointer; font-size: 14px; }
    .btn-tambah { background: #27ae60; }
    .btn-tambah:hover { background: #219150; }
    .btn-hapus { background: #c0392b; }
    .btn-hapus:hover { background: #a93226; }
</style>

<div class="card">
    <h3>Tambah Produk</h3>
    <!-- action eksplisit agar POST handler di dashboard.php bisa menangkap -->
    <form method="post" action="dashboard.php?page=tambah-product&group=products">
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" placeholder="Contoh: BRG001" required>
        </div>
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" placeholder="Masukkan nama barang" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Pakaian">Pakaian</option>
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
                <option value="Alat Tulis">Alat Tulis</option>
            </select>
        </div>
        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" placeholder="0" min="0" required>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" placeholder="0" min="0" required>
        </div>
        <div class="form-group">
            <label>Satuan</label>
            <select name="satuan" required>
                <option value="">-- Pilih Satuan --</option>
                <option value="pcs">pcs</option>
                <option value="box">box</option>
                <option value="kg">kg</option>
                <option value="liter">liter</option>
            </select>
        </div>
        <button type="submit" name="simpan" class="btn btn-tambah">Simpan</button>
        <a href="dashboard.php?page=listproducts&group=products" class="btn btn-hapus">Batal</a>
    </form>
</div>