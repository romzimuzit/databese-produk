<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_ecommerce";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal!");
}
?>

<?php
include "koneksi.php";

// ambil kategori dari URL
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'all';

// query berdasarkan kategori
if ($kategori == 'all') {
    $query = "SELECT * FROM produk";
} else {
    $query = "SELECT * FROM produk WHERE kategori='$kategori'";
}

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
    <style>
        .produk {
            border: 1px solid #ccc;
            padding: 10px;
            margin: 10px;
            width: 250px;
            display: inline-block;
        }
        .filter a {
            margin-right: 10px;
            text-decoration: none;
            padding: 5px 10px;
            background: #007bff;
            color: white;
        }
    </style>
</head>
<body>

<h2>Daftar Produk</h2>

<!-- FILTER PRODUK -->
<div class="filter">
    <a href="?kategori=all">Semua</a>
    <a href="?kategori=elektronik">Elektronik</a>
    <a href="?kategori=fashion">Fashion</a>
    <a href="?kategori=makanan">Makanan</a>
</div>

<hr>

<!-- TAMPIL PRODUK -->
<?php while ($data = mysqli_fetch_assoc($result)) { ?>
    <div class="produk">
        <h3><?= $data['nama']; ?></h3>
        <p>Harga: Rp <?= number_format($data['harga']); ?></p>
        <p><?= $data['deskripsi']; ?></p>
        <small>Kategori: <?= $data['kategori']; ?></small>
    </div>
<?php } ?>

</body>
</html>

