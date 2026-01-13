<?php
session_start();
include 'koneksi.php';

// Cek Login
if (!isset($_SESSION['status'])) {
    header("Location: login.php");
    exit;
}


$q = mysqli_query($conn, "SELECT * FROM tugas ORDER BY deadline ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📝 Daftar Tugas</h2>
            <a href="tugas_form.php" class="btn btn-primary">+ Tambah Tugas</a>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mata Kuliah</th> <th>Judul Tugas</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($q)): 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['nama_matkul'] ?></td>
                            <td><?= $row['nama_tugas'] ?></td>
                            <td>
                                <?= date('d M Y', strtotime($row['deadline'])) ?>
                                <?php 
                                    // Peringatan jika deadline sudah lewat
                                    if($row['deadline'] < date('Y-m-d') && $row['status'] != 'Selesai'){
                                        echo '<span class="badge bg-danger">Telat!</span>';
                                    }
                                ?>
                            </td>
                            <td>
                                <?php 
                                if($row['status']=='Selesai') echo '<span class="badge bg-success">Selesai</span>';
                                elseif($row['status']=='Proses') echo '<span class="badge bg-primary">Proses</span>';
                                else echo '<span class="badge bg-warning text-dark">Pending</span>';
                                ?>
                            </td>
                            <td>
                                <a href="tugas_form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="tugas_proses.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>