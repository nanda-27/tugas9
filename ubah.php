<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM sepatu WHERE id_barang=$id"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data Sepatu</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #ff9966, #ff5e62);
        }
        .form-container {
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }
        h2 { text-align: center; color: #ff5e62; }
        input[type=text], input[type=number] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        input[type=submit] {
            width: 100%;
            background: linear-gradient(to right, #ff9966, #ff5e62);
            border: none;
            color: white;
            padding: 10px;
            font-size: 16px;
            border-radius: 6px;
        }
        a { text-decoration: none; color: #ff5e62; display: block; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Ubah Data Sepatu</h2>
    <form method="post" action="">
        <input type="text" name="nama_barang" value="<?= $data['nama_barang'] ?>" required>
        <input type="number" name="stok" value="<?= $data['stok'] ?>" required>
        <input type="number" name="harga" value="<?= $data['harga'] ?>" required>
        <input type="submit" name="submit" value="Simpan Perubahan">
    </form>
    <a href="index.php">← Kembali</a>
</div>

<?php
if (isset($_POST['submit'])) {
    $nama  = $_POST['nama_barang'];
    $stok  = $_POST['stok'];
    $harga = $_POST['harga'];

    mysqli_query($koneksi, "UPDATE sepatu SET nama_barang='$nama', stok='$stok', harga='$harga' WHERE id_barang=$id");
    header("Location: index.php");
}
?>
</body>
</html>
