<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Sepatu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #0078ff;
        }
        a.button {
            display: inline-block;
            padding: 10px 15px;
            background: linear-gradient(to right, #00c6ff, #0072ff);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th {
            background: #0078ff;
            color: white;
        }
        td, th {
            padding: 10px;
            text-align: center;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        .aksi a {
            margin: 0 5px;
            padding: 5px 10px;
            border-radius: 4px;
            color: white;
        }
        .edit { background: #f9a825; }
        .hapus { background: #e53935; }
    </style>
</head>
<body>
<div class="container">
    <h2>Data Sepatu</h2>
    <a href="tambah.php" class="button">+ Tambah Data</a>
    <table>
        <tr>
            <th>ID Barang</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        <?php
        $result = mysqli_query($koneksi, "SELECT * FROM sepatu");
        while ($data = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$data['id_barang']}</td>
                    <td>{$data['nama_barang']}</td>
                    <td>{$data['stok']}</td>
                    <td>Rp " . number_format($data['harga'], 0, ',', '.') . "</td>
                    <td class='aksi'>
                        <a href='ubah.php?id={$data['id_barang']}' class='edit'>Ubah</a>
                        <a href='hapus.php?id={$data['id_barang']}' class='hapus' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">Hapus</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
