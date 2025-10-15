<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Admin Panel</a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../index.php">Home Toko</a>
                </li>
            </ul>
        </div>
    </nav>
    <div class="container mt-4">
        <h1>Selamat Datang, Admin!</h1>
        <p>Pilih menu untuk mengelola toko Anda.</p>
        <div class="list-group">
            <a href="kelola_produk.php" class="list-group-item list-group-item-action">Kelola Produk</a>
            <a href="#" class="list-group-item list-group-item-action">Kelola Pesanan (Coming Soon)</a>
        </div>
    </div>
</body>
</html>