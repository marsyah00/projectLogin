<?php
if (!isset($_SESSION['cart']))      $_SESSION['cart']      = [];
if (!isset($_SESSION['customers'])) $_SESSION['customers'] = [];
if (!isset($_SESSION['products']))  $_SESSION['products']  = [];

// Hitung total transaksi
$total_transaksi = 0;
$total_item_terjual = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_transaksi += $item['harga'] * $item['jumlah'];
    $total_item_terjual += $item['jumlah'];
}

// Hitung total stok produk
$total_stok = 0;
foreach ($_SESSION['products'] as $p) {
    $total_stok += (int)$p['stok'];
}

// Produk terlaris (jumlah terbanyak di cart)
$produk_terlaris = null;
$max_jual = 0;
foreach ($_SESSION['cart'] as $item) {
    if ($item['jumlah'] > $max_jual) {
        $max_jual = $item['jumlah'];
        $produk_terlaris = $item;
    }
}

// Rekap per kategori dari cart
$rekap_kategori = [];
foreach ($_SESSION['cart'] as $item) {
    $kat = $item['kategori'];
    if (!isset($rekap_kategori[$kat])) {
        $rekap_kategori[$kat] = ['jumlah' => 0, 'total' => 0];
    }
    $rekap_kategori[$kat]['jumlah'] += $item['jumlah'];
    $rekap_kategori[$kat]['total']  += $item['harga'] * $item['jumlah'];
}
arsort($rekap_kategori);
?>

<style>
    /* Summary Cards */
    .lap-summary {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    .lap-summary-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.07);
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .lap-summary-card .icon {
        font-size: 32px;
        width: 56px; height: 56px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
    }
    .lap-summary-card .info { flex: 1; }
    .lap-summary-card .info .label {
        font-size: 12px; color: #888; margin-bottom: 4px;
    }
    .lap-summary-card .info .value {
        font-size: 20px; font-weight: bold; color: #2c3e50;
    }
    .icon-blue   { background: #ebf5fb; }
    .icon-green  { background: #eafaf1; }
    .icon-orange { background: #fef9e7; }
    .icon-purple { background: #f4ecf7; }

    /* Card umum */
    .lap-card {
        background: white; border-radius: 10px;
        padding: 22px; box-shadow: 0 3px 10px rgba(0,0,0,0.07);
        margin-bottom: 20px;
    }
    .lap-card h3 {
        margin: 0 0 18px 0; color: #2c3e50; font-size: 15px;
        border-left: 4px solid #3498db; padding-left: 10px;
    }

    .lap-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    /* Tabel */
    .lap-table { width: 100%; border-collapse: collapse; }
    .lap-table th, .lap-table td {
        padding: 10px 12px; border-bottom: 1px solid #eee;
        text-align: center; font-size: 14px;
    }
    .lap-table th { background: #f0f4f8; color: #2c3e50; font-weight: bold; }
    .lap-table tr:hover td { background: #fafcff; }
    .lap-table tfoot td { font-weight: bold; background: #eaf4fb; }

    /* Badge kategori */
    .badge-kat {
        display: inline-block; padding: 3px 10px;
        border-radius: 20px; font-size: 12px; font-weight: bold;
    }
    .kat-Elektronik { background: #d6eaf8; color: #1a5276; }
    .kat-Pakaian    { background: #f9ebea; color: #922b21; }
    .kat-Makanan    { background: #eafaf1; color: #1e8449; }
    .kat-Minuman    { background: #fef9e7; color: #b7950b; }
    .kat-default    { background: #f4ecf7; color: #6c3483; }

    /* Bar chart sederhana */
    .bar-wrap { margin-bottom: 12px; }
    .bar-label {
        display: flex; justify-content: space-between;
        font-size: 13px; margin-bottom: 4px; color: #555;
    }
    .bar-track {
        background: #ecf0f1; border-radius: 6px; height: 14px; overflow: hidden;
    }
    .bar-fill {
        height: 100%; border-radius: 6px;
        background: linear-gradient(90deg, #3498db, #2ecc71);
        transition: width 0.5s ease;
    }

    /* Stok warning */
    .stok-rendah { color: #e74c3c; font-weight: bold; }
    .stok-aman   { color: #27ae60; }

    /* Kosong state */
    .empty-state {
        text-align: center; padding: 30px 0;
        color: #bbb; font-size: 14px;
    }

    /* Print */
    @media print {
        .no-print { display: none !important; }
    }

    /* Tombol */
    .lap-btn {
        padding: 8px 16px; border-radius: 6px;
        color: white; border: none; cursor: pointer;
        font-size: 13px; text-decoration: none; display: inline-block;
        margin-right: 8px;
    }
    .lap-btn-green  { background: #27ae60; }
    .lap-btn-green:hover { background: #219150; }
</style>

<!-- ===== SUMMARY CARDS ===== -->
<div class="lap-summary">
    <div class="lap-summary-card">
        <div class="icon icon-blue">📦</div>
        <div class="info">
            <div class="label">Total Produk</div>
            <div class="value"><?= count($_SESSION['products']) ?></div>
        </div>
    </div>
    <div class="lap-summary-card">
        <div class="icon icon-green">👥</div>
        <div class="info">
            <div class="label">Total Customer</div>
            <div class="value"><?= count($_SESSION['customers']) ?></div>
        </div>
    </div>
    <div class="lap-summary-card">
        <div class="icon icon-orange">🛒</div>
        <div class="info">
            <div class="label">Item Terjual</div>
            <div class="value"><?= $total_item_terjual ?></div>
        </div>
    </div>
    <div class="lap-summary-card">
        <div class="icon icon-purple">💰</div>
        <div class="info">
            <div class="label">Total Pendapatan</div>
            <div class="value" style="font-size:15px;">
                Rp <?= number_format($total_transaksi, 0, ',', '.') ?>
            </div>
        </div>
    </div>
</div>

<!-- ===== BARIS 2: Transaksi & Rekap Kategori ===== -->
<div class="lap-grid-2">

    <!-- Laporan Transaksi -->
    <div class="lap-card">
        <h3>🧾 Detail Transaksi</h3>
        <?php if (empty($_SESSION['cart'])): ?>
            <div class="empty-state">🛒 Belum ada transaksi.</div>
        <?php else: ?>
        <table class="lap-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1; $grand = 0;
                foreach ($_SESSION['cart'] as $item):
                    $sub = $item['harga'] * $item['jumlah'];
                    $grand += $sub;
                    $katClass = 'kat-' . str_replace(' ', '', $item['kategori']);
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td style="text-align:left;"><?= htmlspecialchars($item['nama_barang']) ?></td>
                    <td>
                        <span class="badge-kat <?= htmlspecialchars($katClass) ?>">
                            <?= htmlspecialchars($item['kategori']) ?>
                        </span>
                    </td>
                    <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                    <td><?= $item['jumlah'] ?> <?= htmlspecialchars($item['satuan']) ?></td>
                    <td><strong>Rp <?= number_format($sub, 0, ',', '.') ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" style="text-align:right;">TOTAL</td>
                    <td style="color:#27ae60;">Rp <?= number_format($grand, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>
        <?php endif; ?>
    </div>

    <!-- Rekap per Kategori -->
    <div class="lap-card">
        <h3>📊 Rekap Penjualan per Kategori</h3>
        <?php if (empty($rekap_kategori)): ?>
            <div class="empty-state">Belum ada data penjualan.</div>
        <?php else:
            $max_total = max(array_column($rekap_kategori, 'total'));
        ?>
        <?php foreach ($rekap_kategori as $kat => $data):
            $pct = $max_total > 0 ? round(($data['total'] / $max_total) * 100) : 0;
        ?>
        <div class="bar-wrap">
            <div class="bar-label">
                <span><?= htmlspecialchars($kat) ?> (<?= $data['jumlah'] ?> item)</span>
                <span>Rp <?= number_format($data['total'], 0, ',', '.') ?></span>
            </div>
            <div class="bar-track">
                <div class="bar-fill" style="width: <?= $pct ?>%"></div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<!-- ===== BARIS 3: List Produk & List Customer ===== -->
<div class="lap-grid-2">

    <!-- Stok Produk -->
    <div class="lap-card">
        <h3>📦 Status Stok Produk</h3>
        <?php if (empty($_SESSION['products'])): ?>
            <div class="empty-state">Belum ada produk.</div>
        <?php else: ?>
        <table class="lap-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['products'] as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['kode_barang']) ?></td>
                    <td style="text-align:left;"><?= htmlspecialchars($p['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($p['kategori']) ?></td>
                    <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                    <td><?= $p['stok'] ?> <?= htmlspecialchars($p['satuan']) ?></td>
                    <td>
                        <?php if ((int)$p['stok'] <= 5): ?>
                            <span class="stok-rendah">⚠️ Rendah</span>
                        <?php else: ?>
                            <span class="stok-aman">✅ Aman</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

    <!-- List Customer -->
    <div class="lap-card">
        <h3>👥 Data Customer</h3>
        <?php if (empty($_SESSION['customers'])): ?>
            <div class="empty-state">Belum ada customer.</div>
        <?php else: ?>
        <table class="lap-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['customers'] as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['kode_pelanggan']) ?></td>
                    <td style="text-align:left;"><?= htmlspecialchars($c['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($c['no_hp']) ?></td>
                    <td><?= htmlspecialchars($c['email']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

</div>

<!-- Tombol Cetak -->
<div style="text-align:right; margin-top:10px;" class="no-print">
    <button class="lap-btn lap-btn-green" onclick="window.print()">🖨️ Cetak Laporan</button>
</div>