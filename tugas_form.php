<?php
session_start();
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['status'])) { header("Location: login.php"); exit; }

$id_tugas = "";
$nama_matkul = "";
$nama_tugas = "";
$deskripsi = "";
$deadline = "";
$status = "Pending";

// Jika Mode Edit (Ada ID di URL)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $q = mysqli_query($conn, "SELECT * FROM tugas WHERE id = '$id'");
    $data = mysqli_fetch_assoc($q);

    $id_tugas = $data['id'];
    $nama_matkul = $data['nama_matkul']; // Ambil teks matkul
    $nama_tugas = $data['nama_tugas'];
    $deskripsi = $data['deskripsi'];
    $deadline = $data['deadline'];
    $status = $data['status'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <div class="card shadow col-md-8 mx-auto">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><?= ($id_tugas) ? 'Edit Tugas' : 'Tambah Tugas Baru' ?></h4>
            </div>
            <div class="card-body">
                <form action="tugas_proses.php" method="POST">
                    <input type="hidden" name="id" value="<?= $id_tugas ?>">

                    <div class="mb-3">
                        <label>Mata Kuliah / Pelajaran</label>
                        <input type="text" name="nama_matkul" class="form-control" 
                               value="<?= $nama_matkul ?>" placeholder="Contoh: Matematika, Algoritma, Sejarah..." required>
                    </div>

                    <div class="mb-3">
                        <label>Judul Tugas</label>
                        <input type="text" name="nama_tugas" class="form-control" value="<?= $nama_tugas ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"><?= $deskripsi ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Deadline</label>
                            <input type="date" name="deadline" class="form-control" value="<?= $deadline ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option value="Pending" <?= ($status == 'Pending') ? 'selected' : '' ?>>Pending</option>
                                <option value="Proses" <?= ($status == 'Proses') ? 'selected' : '' ?>>Proses</option>
                                <option value="Selesai" <?= ($status == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan Tugas</button>
                    <a href="tugas.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>