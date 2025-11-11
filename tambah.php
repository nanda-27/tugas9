<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Sepatu</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #00b09b, #96c93d);
        }
        .form-container {
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }
        h2 { text-align: center; color: #00796b; }
        input[type=text], input[type=number] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        input[type=submit] {
            width: 100%;
            background: linear-gradient(to right, #00b09b, #96c93d);
            border: none;
            color: white;
            padding: 10px;
            font-size: 16px;
            border-radius: 6px;
        }
        a { text-decoration: none; color: #00796b; display: block; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Tambah Data Sepatu</h2>
    <form method="post" action="">
        <input type="text" name="nama_barang" placeholder="Nama Barang" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <input type="number" name="harga" placeholder="Harga" required>
        <input type="submit" name="submit" value="Simpan">
    </form>
    <a href="index.php">← Kembali</a>
</div>

<?php
if (isset($_POST['submit'])) {
    $nama  = $_POST['nama_barang'];
    $stok  = $_POST['stok'];
    $harga = $_POST['harga'];

    $query = "INSERT INTO sepatu (nama_barang, stok, harga) VALUES ('$nama', '$stok', '$harga')";
    mysqli_query($koneksi, $query);
    header("Location: index.php");
}
?>
</body>
</html>
