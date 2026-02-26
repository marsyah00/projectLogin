<h2>Data Produk</h2>

<style>
    .card {
        background: white;
        padding: 20px;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    .card-header h3 { margin: 0; color: #2c3e50; }
    .btn {
        padding: 8px 12px;
        text-decoration: none;
        border-radius: 4px;
        color: white;
        font-size: 14px;
        display: inline-block;
        margin-right: 5px;
        border: none;
        cursor: pointer;
    }
    .btn-tambah  { background: #27ae60; }
    .btn-tambah:hover { background: #219150; }
    .btn-edit    { background: #2980b9; }
    .btn-edit:hover   { background: #1f6397; }
    .btn-hapus   { background: #c0392b; }
    .btn-hapus:hover  { background: #a93226; }
    table { width: 100%; border-collapse: collapse; }
    th, td {
        padding: 12px 10px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }
    th { background: #f8f8f8; font-weight: 600; color: #374151; }
    td.text-center, th.text-center { text-align: center; }
    td.text-right,  th.text-right  { text-align: right; }
    tr:hover { background: #f9f9f9; }
    .badge { padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }
    .badge-ada   { background: #d1fae5; color: #065f46; }
    .badge-habis { background: #fee2e2; color: #991b1b; }
</style>

<?php
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}
?>

<div class="card">
    <div class="card-header">
        <h3>List Produk</h3>
        <!-- group=products (sesuai folder tempat file ini berada) -->
        <a href="dashboard.php?page=tambah-product&group=products" class="btn btn-tambah">+ Tambah Produk</a>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width:45px;">No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th class="text-right">Harga</th>
                <th class="text-center">Stok</th>
                <th class="text-center">Satuan</th>
                <th class="text-center">Status</th>
                <th class="text-center" style="width:140px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($_SESSION['products'])): ?>
                <?php $no = 1; foreach ($_SESSION['products'] as $p): ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($p['kode_barang']); ?></td>
                    <td><?php echo htmlspecialchars($p['nama_barang']); ?></td>
                    <td><?php echo htmlspecialchars($p['kategori']); ?></td>
                    <td class="text-right">Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></td>
                    <td class="text-center"><?php echo $p['stok']; ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($p['satuan']); ?></td>
                    <td class="text-center">
                        <?php if ($p['stok'] > 0): ?>
                            <span class="badge badge-ada">Tersedia</span>
                        <?php else: ?>
                            <span class="badge badge-habis">Habis</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <!-- parameter: kode_barang (sesuai edit-product.php & delete-product.php) -->
                        <a href="dashboard.php?page=edit-product&group=products&kode_barang=<?php echo urlencode($p['kode_barang']); ?>"
                           class="btn btn-edit">Edit</a>
                        <a href="dashboard.php?page=delete-product&group=products&kode_barang=<?php echo urlencode($p['kode_barang']); ?>"
                           class="btn btn-hapus"
                           onclick="return confirm('Yakin hapus produk <?php echo htmlspecialchars($p['nama_barang']); ?>?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" style="text-align:center; padding:30px; color:#9ca3af;">
                        Belum ada data produk. Klik <strong>+ Tambah Produk</strong> untuk menambahkan.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
