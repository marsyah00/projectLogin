<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_pelanggan = $_POST['kode_pelanggan'] ?? '';
    $nama_pelanggan = $_POST['nama_pelanggan'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';
    $email = $_POST['email'] ?? '';

    // Inisialisasi array jika belum ada
    if (!isset($_SESSION['customers'])) {
        $_SESSION['customers'] = [];
    }

    $_SESSION['customers'][] = [
        'kode_pelanggan' => $kode_pelanggan,
        'nama_pelanggan' => $nama_pelanggan,
        'alamat' => $alamat,
        'no_hp' => $no_hp,
        'email' => $email,
    ];

    header("Location: dashboard.php?page=listpelanggan&group=customer");
    exit;
}
?>

<h2>Tambah Customer</h2>
<style>
    .card {
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        max-width: 720px;
        margin-right: auto;
        margin-left: 0;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }

    .card h3 {
        margin-bottom: 20px;
        border-bottom: 1px solid #ddd;
        padding-bottom: 10px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
    }

    input, textarea {
        width: 100%;
        background-color: white;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    textarea {
        resize: vertical;
        min-height: 80px;
    }

    input:focus, textarea:focus {
        outline: none;
        border-color: #3498db;
    }

    .btn {
        padding: 10px 16px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-tambah {
        background: #27ae60;
    }

    .btn-tambah:hover {
        background: #219150;
    }

    .btn-hapus {
        background: #c0392b;
    }

    .btn-hapus:hover {
        background: #a93226;
    }
</style>

<div class="card">
    <h3>Form Tambah Customer</h3>
    <form method="post">
        <div class="form-group">
            <label>Kode Pelanggan</label>
            <input type="text" name="kode_pelanggan" placeholder="Contoh: CUST001" required>
        </div>
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" placeholder="Masukkan nama lengkap" required>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" placeholder="Masukkan alamat lengkap" required></textarea>
        </div>
        <div class="form-group">
            <label>No HP</label>
            <input type="text" name="no_hp" placeholder="Contoh: 081234567890" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Contoh: customer@email.com" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-tambah">Simpan</button>
        <a href="dashboard.php?page=listpelanggan&group=customer" class="btn btn-hapus">Batal</a>
    </form>
</div>