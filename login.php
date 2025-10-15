<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $ambil = $koneksi->query("SELECT * FROM users WHERE email='$email'");
    $akunyangcocok = $ambil->num_rows;

    if($akunyangcocok==1){
        $akun = $ambil->fetch_assoc();
        if(password_verify($password, $akun['password'])){
            $_SESSION['user_id'] = $akun['id_user'];
            $_SESSION['nama'] = $akun['nama_lengkap'];
            echo "<script>alert('Login sukses');</script>";
            echo "<script>location='checkout.php';</script>";
        } else {
            echo "<script>alert('Login gagal, password salah');</script>";
        }
    } else {
        echo "<script>alert('Login gagal, email tidak ditemukan');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Login Pelanggan</div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-primary">Login</button>
                            <p class="mt-3">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>