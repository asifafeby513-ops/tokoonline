<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION["user_id"])){
    echo "<script>alert('Anda harus login untuk checkout');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

if(empty($_SESSION["keranjang"])){
    echo "<script>alert('Keranjang Anda kosong');</script>";
    echo "<script>location='index.php';</script>";
    exit();
}

// Proses checkout (simpan ke database)
if(isset($_POST['checkout'])){
    $id_user = $_SESSION['user_id'];
    $tanggal_pesanan = date("Y-m-d H:i:s");
    $total = 0;
    foreach ($_SESSION["keranjang"] as $id_produk => $jumlah){
        $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
        $pecah = $ambil->fetch_assoc();
        $total += $pecah['harga'] * $jumlah;
    }

    $metode_pembayaran = $_POST['metode_pembayaran'];
    $koneksi->query("INSERT INTO pesanan (id_user, tanggal_pesanan, total, metode_pembayaran) VALUES ('$id_user', '$tanggal_pesanan', '$total', '$metode_pembayaran')");
    $id_pesanan_baru = $koneksi->insert_id;

    foreach ($_SESSION["keranjang"] as $id_produk => $jumlah){
        $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
        $pecah = $ambil->fetch_assoc();
        $harga = $pecah['harga'];
        $koneksi->query("INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga) VALUES ('$id_pesanan_baru', '$id_produk', '$jumlah', '$harga')");
    }

    unset($_SESSION['keranjang']);

    echo "<script>alert('Pembelian sukses!');</script>";
    echo "<script>location='index.php';</script>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Konfirmasi Checkout</h2>
        <p>Silakan periksa kembali pesanan Anda sebelum melanjutkan.</p>
        <table class="table table-bordered">
            <thead>
                <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
            <?php $totalbelanja = 0; ?>
            <?php foreach ($_SESSION["keranjang"] as $id_produk => $jumlah): 
                $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
                $pecah = $ambil->fetch_assoc();
                $subharga = $pecah["harga"]*$jumlah;
                $totalbelanja+=$subharga;
            ?>
            <tr>
                <td><?php echo $pecah['nama_produk']; ?></td>
                <td><?php echo $jumlah; ?></td>
                <td>Rp. <?php echo number_format($subharga); ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><th colspan="2">Total</th><th>Rp. <?php echo number_format($totalbelanja); ?></th></tr>
            </tfoot>
        </table>
        <form method="post">
            <div class="mb-3">
                <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                <select class="form-select" name="metode_pembayaran" id="metode_pembayaran" required>
                    <option value="">Pilih Metode Pembayaran</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="COD">COD (Bayar di Tempat)</option>
                </select>
            </div>
            <button class="btn btn-success" name="checkout">Konfirmasi Pesanan</button>
        </form>
    </div>
</body>
</html>