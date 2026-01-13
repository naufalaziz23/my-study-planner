<?php
session_start();
include 'koneksi.php';


if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id']; 
$nama_user = $_SESSION['nama'];




$q_selesai = mysqli_query($conn, "SELECT COUNT(*) as total FROM tugas WHERE status = 'Selesai'"); // Hitung Tugas Selesai
$d_selesai = mysqli_fetch_assoc($q_selesai);

$q_tugas = mysqli_query($conn, "SELECT COUNT(*) as total FROM tugas WHERE status != 'Selesai'"); // Hitung Tugas Pending
$d_tugas = mysqli_fetch_assoc($q_tugas);

$q_jam = mysqli_query($conn, "SELECT SUM(durasi_menit) as total_menit FROM riwayat_belajar WHERE user_id = '$user_id'");
$d_jam = mysqli_fetch_assoc($q_jam);
$total_menit = $d_jam['total_menit'] ? $d_jam['total_menit'] : 0;
$jam_belajar = floor($total_menit / 60);
$sisa_menit  = $total_menit % 60;


$q_grafik = mysqli_query($conn, "SELECT tanggal, SUM(durasi_menit) as total_harian 
                                 FROM riwayat_belajar 
                                 WHERE user_id = '$user_id' 
                                 GROUP BY tanggal 
                                 ORDER BY tanggal DESC LIMIT 7");

$labels = [];
$data_durasi = []; 

while($row = mysqli_fetch_assoc($q_grafik)) {
    
    array_unshift($labels, date('d M', strtotime($row['tanggal'])));
    array_unshift($data_durasi, $row['total_harian']);
}


$json_labels = json_encode($labels);
$json_data = json_encode($data_durasi);


$q_riwayat = mysqli_query($conn, "SELECT * FROM riwayat_belajar 
                                  WHERE user_id = '$user_id' 
                                  ORDER BY id DESC LIMIT 5");

// D. Data Deadline Tugas
$q_list_tugas = mysqli_query($conn, "SELECT * FROM tugas WHERE status != 'Selesai' ORDER BY deadline ASC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Statistik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 

    <style>
        .card-icon { font-size: 2rem; opacity: 0.8; }
        .bg-gradient-primary { background: linear-gradient(45deg, #4e73df, #224abe); } 
        .bg-gradient-success { background: linear-gradient(45deg, #1cc88a, #13855c); } 
        .bg-gradient-warning { background: linear-gradient(45deg, #f6c23e, #dda20a); } 
    </style>
</head>
<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <div class="container pb-5">
        
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-gradient-primary h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Tugas Selesai</div>
                                <div class="h3 mb-0 font-weight-bold"><?= $d_selesai['total'] ?> Selesai</div>
                            </div>
                            <div class="col-auto"><div class="card-icon">✅</div></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-white bg-gradient-warning h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Tugas Pending</div>
                                <div class="h3 mb-0 font-weight-bold"><?= $d_tugas['total'] ?> Tugas</div>
                            </div>
                            <div class="col-auto"><div class="card-icon">⚠️</div></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-white bg-gradient-success h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Total Jam Terbang</div>
                                <div class="h3 mb-0 font-weight-bold"><?= $jam_belajar ?>j <?= $sisa_menit ?>m</div>
                            </div>
                            <div class="col-auto"><div class="card-icon">🚀</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            
            <div class="col-lg-7 mb-4">
                <div class="card shadow mb-4 h-100">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">📊 Grafik Belajar (7 Hari Terakhir)</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-area" style="height: 300px;">
                            <canvas id="myAreaChart"></canvas>
                        </div>
                        <small class="text-muted text-center d-block mt-2">Menampilkan total menit belajar per hari</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 mb-4">
                <div class="card shadow mb-4 h-100">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">🕒 Log Timer Terakhir</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Matkul</th>
                                        <th>Durasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(mysqli_num_rows($q_riwayat) > 0): ?>
                                        <?php while($log = mysqli_fetch_assoc($q_riwayat)): ?>
                                        <tr>
                                            <td style="font-size:0.9rem;">
                                                <?= date('d M', strtotime($log['tanggal'])) ?>
                                            </td>
                                            <td style="font-size:0.9rem;">
                                                <strong><?= $log['nama_matkul'] ?></strong><br>
                                                <small class="text-muted">"<?= substr($log['catatan'], 0, 20) ?>..."</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-info text-dark"><?= $log['durasi_menit'] ?> mnt</span>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="3" class="text-center py-3">Belum ada riwayat. Yuk mulai timer!</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <a href="timer.php" class="btn btn-sm btn-primary">Mulai Timer Baru ▶</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">🔥 Deadline Terdekat</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Pelajaran</th>
                                <th>Tugas</th>
                                <th>Deadline</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($q_list_tugas) > 0): ?>
                                <?php while($tugas = mysqli_fetch_assoc($q_list_tugas)): ?>
                                    <tr>
                                        <td><?= $tugas['nama_matkul'] ?></td>
                                        <td><?= $tugas['nama_tugas'] ?></td>
                                        <td><?= date('d M Y', strtotime($tugas['deadline'])) ?></td>
                                        <td><span class="badge bg-warning text-dark"><?= $tugas['status'] ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center">Aman! Tidak ada deadline dekat. 😎</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        
        const labels = <?= $json_labels; ?>; // Tanggal
        const dataDurasi = <?= $json_data; ?>; // Durasi Menit

        const ctx = document.getElementById('myAreaChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Menit Belajar',
                    data: dataDurasi,
                    backgroundColor: 'rgba(78, 115, 223, 0.7)', // Warna Batang Biru
                    borderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Durasi (Menit)' }
                    }
                },
                plugins: {
                    legend: { display: false } 
                }
            }
        });
    </script>
</body>
</html>