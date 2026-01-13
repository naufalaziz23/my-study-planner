<?php
include 'koneksi.php';

if (isset($_POST['daftar'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password
    $nama = $_POST['nama'];

    $q = mysqli_query($conn, "INSERT INTO users (username, password, nama_lengkap) VALUES ('$username', '$password', '$nama')");
    
    if ($q) {
        echo "<script>alert('Daftar berhasil! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Gagal daftar (Username mungkin sudah ada).');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Daftar Akun</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh">
    <div class="card p-4 shadow" style="width:350px">
        <h3 class="text-center">Daftar</h3>
        <form method="POST">
            <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>
            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <button type="submit" name="daftar" class="btn btn-primary w-100">Daftar</button>
        </form>
        <a href="login.php" class="text-center d-block mt-2">Sudah punya akun? Login</a>
    </div>
</body>
</html>