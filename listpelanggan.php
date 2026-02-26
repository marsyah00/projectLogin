<h2>Data Customer</h2>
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

    .btn {
        padding: 8px 12px;
        text-decoration: none;
        border-radius: 4px;
        color: white;
        font-size: 14px;
        display: inline-block;
        margin-right: 5px;
    }

    .btn-tambah {
        background: #27ae60;
    }

    .btn-tambah:hover {
        background: #219150;
    }

    .btn-edit {
        background: #2980b9;
    }

    .btn-edit:hover {
        background: #1f6397;
    }

    .btn-hapus {
        background: #c0392b;
    }

    .btn-hapus:hover {
        background: #a93226;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 12px 10px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }

    th {
        background: #f8f8f8;
        font-weight: 600;
    }

    td.text-center, th.text-center {
        text-align: center;
    }

    tr:hover {
        background: #f9f9f9;
    }
</style>

<div class="card">
    <div class="card-header">
        <h3>List Customer</h3>
        <a href="dashboard.php?page=tambahpelanggan&group=customer" class="btn btn-tambah">+ Tambah Customer</a>
    </div> 
    <table>
        <tr>
            <th class="text-center">No</th>
            <th>Kode Pelanggan</th>
            <th>Nama Pelanggan</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Email</th>
            <th class="text-center">Aksi</th>
        </tr>

        <?php
        if (isset($_SESSION['customers']) && !empty($_SESSION['customers'])) {
            $i = 1;
            foreach ($_SESSION['customers'] as $index => $customer) {
                echo "<tr>";
                echo "<td class='text-center'>" . $i++ . "</td>";
                echo "<td>" . $customer['kode_pelanggan'] . "</td>";
                echo "<td>" . $customer['nama_pelanggan'] . "</td>";
                echo "<td>" . $customer['alamat'] . "</td>";
                echo "<td>" . $customer['no_hp'] . "</td>";
                echo "<td>" . $customer['email'] . "</td>";
                echo "<td class='text-center'>";
                echo "<a href='dashboard.php?page=edit-customer&group=customer&kode_pelanggan=" . $customer['kode_pelanggan'] . "' class='btn btn-edit'>Edit</a>";
                echo "<a href='dashboard.php?page=delete-customer&group=customer&kode_pelanggan=" . $customer['kode_pelanggan'] . "' class='btn btn-hapus' onclick=\"return confirm('Yakin hapus data customer ini?')\">Hapus</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7' style='text-align:center; padding: 20px;'>Belum Ada Data Customer</td></tr>";
        }
        ?>
    </table>
</div>