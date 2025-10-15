<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card {
            height: 100%;
        }
        .card .card-img-top {
            height: 200px;
            object-fit: cover;
            background-color: #f8f9fa;
        }
        .card .card-body {
            display: flex;
            flex-direction: column;
        }
        .card .card-title {
            flex-shrink: 0;
        }
        .card .card-text {
            flex-grow: 1;
        }
        .card .btn {
            flex-shrink: 0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">TokoOnline</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="keranjang.php">Keranjang</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/index.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <?php
            $query = "SELECT * FROM produk";
            $result = mysqli_query($koneksi, $query);
            while ($produk = mysqli_fetch_assoc($result)):
            ?>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <img src="asset/img/<?php echo $produk['gambar']; ?>" class="card-img-top" alt="<?php echo $produk['nama_produk']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $produk['nama_produk']; ?></h5>
                        <p class="card-text"><?php echo $produk['deskripsi']; ?></p>
                        <p class="card-text"><strong>Rp <?php echo number_format($produk['harga']); ?></strong></p>
                        <a href="tambah_keranjang.php?id=<?php echo $produk['id_produk']; ?>" class="btn btn-primary">Tambah ke Keranjang</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>