<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    $user = mysqli_fetch_assoc($q);

    if ($user && password_verify($password, $user['password'])) {
        // --- KUNCI UTAMA AGAR SISTEM "REAL" ---
        // Kita simpan ID user yang asli ke dalam SESSION
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama_lengkap'];
        $_SESSION['status'] = "login";
        
        header("Location: index.php"); // Lempar ke Dashboard
    } else {
        echo "<script>alert('Username atau Password salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-primary d-flex justify-content-center align-items-center" style="height:100vh">
    <div class="card p-4 shadow" style="width:350px">
        <h3 class="text-center">Login StudyPlanner</h3>
        <form method="POST">
            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <button type="submit" name="login" class="btn btn-success w-100">Masuk</button>
        </form>
        <a href="register.php" class="text-center d-block mt-2">Belum punya akun? Daftar</a>
    </div>
</body>
</html>