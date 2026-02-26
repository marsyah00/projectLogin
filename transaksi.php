<?php
if (!isset($_SESSION['cart']))      $_SESSION['cart']      = [];
if (!isset($_SESSION['customers'])) $_SESSION['customers'] = [];
if (!isset($_SESSION['products']))  $_SESSION['products']  = [];

// Hapus item dari cart
if (isset($_GET['hapus'])) {
    $idx = (int)$_GET['hapus'];
    if (isset($_SESSION['cart'][$idx])) {
        unset($_SESSION['cart'][$idx]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: dashboard.php?page=transaksi&group=transaksi");
    exit;
}

// Reset semua transaksi
if (isset($_GET['reset'])) {
    $_SESSION['cart'] = [];
    unset($_SESSION['transaksi_customer']);
    header("Location: dashboard.php?page=transaksi&group=transaksi");
    exit;
}

// Simpan customer yang dipilih
if (isset($_POST['pilih_customer'])) {
    $_SESSION['transaksi_customer'] = $_POST['kode_pelanggan'];
    header("Location: dashboard.php?page=transaksi&group=transaksi&sukses_customer=1");
    exit;
}

// Tambah item produk ke cart
if (isset($_POST['tambah_item'])) {
    $kode_barang = $_POST['kode_barang'] ?? '';
    $jumlah      = (int)($_POST['jumlah'] ?? 1);

    $produk_dipilih = null;
    foreach ($_SESSION['products'] as $p) {
        if ($p['kode_barang'] === $kode_barang) {
            $produk_dipilih = $p;
            break;
        }
    }

    if ($produk_dipilih && $jumlah > 0) {
        if ($jumlah > (int)$produk_dipilih['stok']) {
            header("Location: dashboard.php?page=transaksi&group=penjualan&error=stok");
            exit;
        }

        $found = false;
        foreach ($_SESSION['cart'] as $i => $item) {
            if ($item['kode_barang'] === $kode_barang) {
                $_SESSION['cart'][$i]['jumlah'] += $jumlah;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $_SESSION['cart'][] = [
                'kode_barang' => $produk_dipilih['kode_barang'],
                'nama_barang' => $produk_dipilih['nama_barang'],
                'kategori'    => $produk_dipilih['kategori'],
                'harga'       => (int)$produk_dipilih['harga'],
                'satuan'      => $produk_dipilih['satuan'],
                'jumlah'      => $jumlah,
            ];
        }
        header("Location: dashboard.php?page=transaksi&group=penjualan&sukses=1");
        exit;
    }

    header("Location: dashboard.php?page=transaksi&group=penjualan&error=produk");
    exit;
}

// Ambil data customer aktif
$customer_aktif = null;
if (!empty($_SESSION['transaksi_customer'])) {
    foreach ($_SESSION['customers'] as $c) {
        if ($c['kode_pelanggan'] === $_SESSION['transaksi_customer']) {
            $customer_aktif = $c;
            break;
        }
    }
}
?>

<style>
    .alert {
        padding: 12px 16px; border-radius: 8px;
        margin-bottom: 15px; font-size: 14px;
    }
    .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .alert-danger  { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffc107; }

    .layout-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .trx-card {
        background: white; border-radius: 10px;
        padding: 22px; box-shadow: 0 3px 10px rgba(0,0,0,0.07);
        margin-bottom: 20px;
    }
    .trx-card h3 {
        margin: 0 0 18px 0; color: #2c3e50; font-size: 15px;
        border-left: 4px solid #3498db; padding-left: 10px;
    }

    .trx-form-group { margin-bottom: 13px; }
    .trx-form-group label {
        display: block; font-weight: bold;
        font-size: 13px; color: #555; margin-bottom: 5px;
    }
    .trx-form-group input,
    .trx-form-group select {
        width: 100%; padding: 9px 11px;
        border: 1px solid #ccc; border-radius: 6px; font-size: 14px;
        box-sizing: border-box;
    }
    .trx-form-group input:focus,
    .trx-form-group select:focus {
        outline: none; border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52,152,219,0.12);
    }
    .trx-form-group input[readonly] { background: #f5f5f5; color: #888; }

    .customer-info-box {
        background: #eaf4fb; border: 1px solid #aed6f1;
        border-radius: 8px; padding: 14px 16px;
        font-size: 13px; color: #2c3e50; line-height: 1.9;
        margin-top: 15px;
    }
    .customer-info-box strong { color: #1a5276; }
    .badge-aktif {
        display: inline-block; background: #27ae60; color: white;
        padding: 2px 10px; border-radius: 20px;
        font-size: 11px; margin-left: 6px; vertical-align: middle;
    }

    .trx-table { width: 100%; border-collapse: collapse; }
    .trx-table th, .trx-table td {
        padding: 10px 12px; border-bottom: 1px solid #eee;
        text-align: center; font-size: 14px;
    }
    .trx-table th { background: #f0f4f8; color: #2c3e50; font-weight: bold; }
    .trx-table tr:hover td { background: #fafcff; }
    .trx-table tfoot td { font-weight: bold; background: #eaf4fb; font-size: 15px; }

    .trx-btn {
        padding: 8px 14px; border-radius: 5px;
        color: white; border: none; cursor: pointer;
        font-size: 13px; text-decoration: none; display: inline-block;
    }
    .trx-btn-sm { padding: 6px 10px; font-size: 12px; }
    .trx-btn-green  { background: #27ae60; } .trx-btn-green:hover  { background: #219150; }
    .trx-btn-blue   { background: #2980b9; } .trx-btn-blue:hover   { background: #2471a3; }
    .trx-btn-red    { background: #e74c3c; } .trx-btn-red:hover    { background: #c0392b; }
    .trx-btn-orange { background: #f39c12; } .trx-btn-orange:hover { background: #d68910; }

    .trx-action-bar {
        display: flex; justify-content: space-between;
        align-items: center; margin-top: 16px;
        padding-top: 14px; border-top: 1px solid #eee;
    }

    .trx-stok-info { font-size: 12px; color: #888; margin-top: 4px; }
    .trx-stok-habis { color: #e74c3c; font-weight: bold; }
</style>

<!-- Notifikasi -->
<?php if (isset($_GET['sukses'])): ?>
    <div class="alert alert-success">✅ Produk berhasil ditambahkan ke transaksi!</div>
<?php elseif (isset($_GET['sukses_customer'])): ?>
    <div class="alert alert-success">✅ Customer berhasil dipilih!</div>
<?php elseif (isset($_GET['error']) && $_GET['error'] === 'stok'): ?>
    <div class="alert alert-danger">❌ Jumlah melebihi stok yang tersedia!</div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-danger">❌ Terjadi kesalahan, coba lagi.</div>
<?php endif; ?>

<?php if (empty($_SESSION['customers'])): ?>
    <div class="alert alert-warning">⚠️ Belum ada customer. <a href="dashboard.php?page=tambahpelanggan&group=customer">Tambah dulu →</a></div>
<?php endif; ?>
<?php if (empty($_SESSION['products'])): ?>
    <div class="alert alert-warning">⚠️ Belum ada produk. <a href="dashboard.php?page=tambah-product&group=produk">Tambah dulu →</a></div>
<?php endif; ?>

<!-- Pilih Customer & Tambah Produk -->
<div class="layout-grid">

    <!-- Kiri: Pilih Customer -->
    <div class="trx-card">
        <h3>👥 Pilih Customer</h3>
        <form method="POST">
            <div class="trx-form-group">
                <label>Customer</label>
                <select name="kode_pelanggan" required>
                    <option value="">-- Pilih Customer --</option>
                    <?php foreach ($_SESSION['customers'] as $c): ?>
                    <option value="<?= htmlspecialchars($c['kode_pelanggan']) ?>"
                        <?= (!empty($_SESSION['transaksi_customer']) && $_SESSION['transaksi_customer'] === $c['kode_pelanggan']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['kode_pelanggan']) ?> — <?= htmlspecialchars($c['nama_pelanggan']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" name="pilih_customer" class="trx-btn trx-btn-blue">✔ Pilih Customer</button>
        </form>

        <?php if ($customer_aktif): ?>
        <div class="customer-info-box">
            <strong><?= htmlspecialchars($customer_aktif['nama_pelanggan']) ?></strong>
            <span class="badge-aktif">Terpilih</span><br>
            📍 <?= htmlspecialchars($customer_aktif['alamat']) ?><br>
            📞 <?= htmlspecialchars($customer_aktif['no_hp']) ?><br>
            ✉️ <?= htmlspecialchars($customer_aktif['email']) ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Kanan: Tambah Produk -->
    <div class="trx-card">
        <h3>📦 Tambah Produk ke Transaksi</h3>
        <form method="POST">
            <div class="trx-form-group">
                <label>Pilih Produk</label>
                <select name="kode_barang" id="selectProduk" required onchange="isiDetailProduk(this)">
                    <option value="">-- Pilih Produk --</option>
                    <?php foreach ($_SESSION['products'] as $p): ?>
                    <option value="<?= htmlspecialchars($p['kode_barang']) ?>"
                            data-harga="<?= (int)$p['harga'] ?>"
                            data-stok="<?= (int)$p['stok'] ?>"
                            data-satuan="<?= htmlspecialchars($p['satuan']) ?>">
                        <?= htmlspecialchars($p['kode_barang']) ?> — <?= htmlspecialchars($p['nama_barang']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="trx-form-group">
                <label>Harga Satuan</label>
                <input type="text" id="preview_harga" readonly placeholder="— otomatis —">
            </div>
            <div class="trx-form-group">
                <label>Stok Tersedia</label>
                <input type="text" id="preview_stok" readonly placeholder="— otomatis —">
            </div>
            <div class="trx-form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" id="inputJumlah"
                       min="1" value="1" required oninput="hitungPreview()">
                <div class="trx-stok-info" id="preview_subtotal"></div>
            </div>
            <button type="submit" name="tambah_item" class="trx-btn trx-btn-green">+ Tambah ke Transaksi</button>
        </form>
    </div>

</div>

<!-- Tabel Transaksi -->
<div class="trx-card">
    <h3>🧾 Daftar Item Transaksi
        <?php if ($customer_aktif): ?>
            <span style="font-weight:normal; font-size:13px; color:#555; margin-left:8px;">
                — <?= htmlspecialchars($customer_aktif['nama_pelanggan']) ?>
                (<?= htmlspecialchars($customer_aktif['kode_pelanggan']) ?>)
            </span>
        <?php endif; ?>
    </h3>

    <?php if (empty($_SESSION['cart'])): ?>
        <p style="color:#bbb; text-align:center; padding:30px 0; font-size:15px;">
            🛒 Belum ada item. Pilih produk di atas untuk mulai transaksi.
        </p>
    <?php else: ?>
    <table class="trx-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1; $total = 0;
            foreach ($_SESSION['cart'] as $index => $item):
                $subtotal = $item['harga'] * $item['jumlah'];
                $total += $subtotal;
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($item['kode_barang']) ?></td>
                <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                <td><?= htmlspecialchars($item['kategori']) ?></td>
                <td><?= htmlspecialchars($item['satuan']) ?></td>
                <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                <td><?= $item['jumlah'] ?></td>
                <td><strong>Rp <?= number_format($subtotal, 0, ',', '.') ?></strong></td>
                <td>
                    <a href="dashboard.php?page=transaksi&group=transaksi&hapus=<?= $index ?>"
                       class="trx-btn trx-btn-red trx-btn-sm"
                       onclick="return confirm('Yakin hapus item ini?')">🗑️ Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" style="text-align:right; color:#2c3e50;">💰 TOTAL KESELURUHAN</td>
                <td colspan="2" style="color:#27ae60;">
                    Rp <?= number_format($total, 0, ',', '.') ?>
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="trx-action-bar">
        <a href="dashboard.php?page=transaksi&group=transaksi&reset=true"
           class="trx-btn trx-btn-orange"
           onclick="return confirm('Yakin reset semua transaksi?')">
           🔄 Reset Transaksi
        </a>
        <button class="trx-btn trx-btn-green" onclick="window.print()">🖨️ Cetak Struk</button>
    </div>
    <?php endif; ?>
</div>

<script>
function isiDetailProduk(select) {
    const opt = select.options[select.selectedIndex];
    if (select.value) {
        document.getElementById('preview_harga').value =
            'Rp ' + parseInt(opt.dataset.harga).toLocaleString('id-ID');
        document.getElementById('preview_stok').value =
            opt.dataset.stok + ' ' + opt.dataset.satuan;
        document.getElementById('inputJumlah').max = opt.dataset.stok;
        hitungPreview();
    } else {
        document.getElementById('preview_harga').value = '';
        document.getElementById('preview_stok').value = '';
        document.getElementById('preview_subtotal').textContent = '';
    }
}

function hitungPreview() {
    const sel    = document.getElementById('selectProduk');
    const opt    = sel.options[sel.selectedIndex];
    const jumlah = parseInt(document.getElementById('inputJumlah').value) || 0;
    const el     = document.getElementById('preview_subtotal');

    if (sel.value && jumlah > 0) {
        const harga = parseInt(opt.dataset.harga);
        const stok  = parseInt(opt.dataset.stok);
        if (jumlah > stok) {
            el.innerHTML = '<span class="trx-stok-habis">⚠️ Jumlah melebihi stok!</span>';
        } else {
            el.textContent = 'Subtotal: Rp ' + (harga * jumlah).toLocaleString('id-ID');
        }
    }
}
</script>
