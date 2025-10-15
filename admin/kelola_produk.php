<?php
include '../koneksi.php';

// Logika Tambah Produk
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_FILES['gambar']['name'];
    $lokasi = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($lokasi, "../asset/img/".$gambar);

    $koneksi->query("INSERT INTO produk (nama_produk, harga, deskripsi, gambar) VALUES ('$nama','$harga','$deskripsi','$gambar')");
    echo "<script>alert('Produk berhasil ditambahkan');</script>";
    echo "<script>location='kelola_produk.php';</script>";
}

// Logika Hapus Produk
if(isset($_GET['hapus'])){
    $id_produk = $_GET['hapus'];
    $koneksi->query("DELETE FROM produk WHERE id_produk='$id_produk'");
    echo "<script>alert('Produk berhasil dihapus');</script>";
    echo "<script>location='kelola_produk.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk</title>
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
    <div class="container mt-5">
        <h2>Kelola Produk</h2>
        <hr>
        <!-- Form Tambah Produk -->
        <div class="card mb-4">
            <div class="card-header">Tambah Produk Baru</div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" name="gambar" class="form-control" required>
                    </div>
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                </form>
            </div>
        </div>

        <!-- Tabel Daftar Produk -->
        <h3>Daftar Produk</h3>
        <table class="table table-bordered">
            <thead>
                <tr><th>No</th><th>Nama</th><th>Harga</th><th>Gambar</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php 
                $nomor = 1;
                $ambil = $koneksi->query("SELECT * FROM produk");
                while($pecah = $ambil->fetch_assoc()){ 
                ?>
                <tr>
                    <td><?php echo $nomor++; ?></td>
                    <td><?php echo $pecah['nama_produk']; ?></td>
                    <td>Rp. <?php echo number_format($pecah['harga']); ?></td>
                    <td><img src="../asset/img/<?php echo $pecah['gambar']; ?>" width="100"></td>
                    <td>
                        <a href="#" class="btn btn-warning btn-sm">Ubah</a>
                        <a href="kelola_produk.php?hapus=<?php echo $pecah['id_produk']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <a href="index.php" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>
</body>
</html>