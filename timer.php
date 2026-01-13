<?php
session_start();
include 'koneksi.php';

// 1. Cek Login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// --- PROSES SIMPAN DURASI ---
if (isset($_POST['selesai_belajar'])) {
    // Ambil data Teks Matkul & Catatan
    $nama_matkul = $_POST['nama_matkul']; 
    $catatan = $_POST['catatan'];
    $durasi_menit = $_POST['durasi_final']; 
    $tanggal = date('Y-m-d');

    // Hanya simpan jika durasi > 0
    if ($durasi_menit > 0) {
        // Simpan langsung teks nama_matkul ke database
        $q = "INSERT INTO riwayat_belajar (user_id, nama_matkul, tanggal, durasi_menit, catatan) 
              VALUES ('$user_id', '$nama_matkul', '$tanggal', '$durasi_menit', '$catatan')";
        
        if(mysqli_query($conn, $q)){
            echo "<script>alert('Hebat! Log belajar berhasil disimpan.'); window.location='index.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Waktu belajar terlalu singkat!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Timer Belajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .timer-display { font-size: 5rem; font-weight: bold; font-family: monospace; color: #333; }
        /* Animasi kedip saat pause/idle */
        .blink { animation: blinker 1s linear infinite; }
        @keyframes blinker { 50% { opacity: 0; } }
    </style>
</head>
<body class="bg-light text-center">

    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <h1>⏱️ Mode Fokus Belajar</h1>
        <p>Ketik subjek pelajaranmu, lalu mulai timer.</p>

        <form method="POST" id="formBelajar">
            
            <div class="row justify-content-center mb-4">
                <div class="col-md-6">
                    <input type="text" name="nama_matkul" class="form-control form-control-lg text-center" 
                           placeholder="Mau belajar apa hari ini? (Cth: Matematika)" required>
                </div>
            </div>

            <div class="timer-display mb-4" id="timer">00:00:00</div>

            <div id="controls">
                <button type="button" class="btn btn-success btn-lg px-5" onclick="startTimer()" id="btnStart">▶ Mulai Belajar</button>
                <button type="button" class="btn btn-danger btn-lg px-5 d-none" onclick="stopTimer()" id="btnStop">⏹ Selesai</button>
            </div>

            <div id="saveArea" class="d-none mt-4">
                <input type="hidden" name="durasi_final" id="inputDurasi">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <textarea name="catatan" class="form-control mb-3" placeholder="Tulis ringkasan singkat apa yang dipelajari..." required></textarea>
                        <button type="submit" name="selesai_belajar" class="btn btn-primary w-100">Simpan ke Riwayat</button>
                    </div>
                </div>
            </div>

        </form>
    </div>

    <script>
        let seconds = 0;
        let interval = null;
        let isRunning = false;

        function updateDisplay() {
            const hrs = Math.floor(seconds / 3600).toString().padStart(2, '0');
            const mins = Math.floor((seconds % 3600) / 60).toString().padStart(2, '0');
            const secs = (seconds % 60).toString().padStart(2, '0');
            document.getElementById('timer').innerText = `${hrs}:${mins}:${secs}`;
        }

        function startTimer() {
            if (isRunning) return;
            
            // Validasi Input
            const inputMatkul = document.querySelector('input[name="nama_matkul"]');
            if(!inputMatkul.value.trim()) {
                alert("Isi dulu nama pelajarannya dong!");
                inputMatkul.focus();
                return;
            }

            // Kunci input & Ubah tombol
            inputMatkul.setAttribute('readonly', true);
            document.getElementById('btnStart').classList.add('d-none');
            document.getElementById('btnStop').classList.remove('d-none');
            
            isRunning = true;
            interval = setInterval(() => {
                seconds++;
                updateDisplay();
            }, 1000);
        }

        function stopTimer() {
            clearInterval(interval);
            isRunning = false;

            // Hitung menit (pembulatan ke atas)
            let totalMenit = Math.ceil(seconds / 60);
            
            // Masukkan ke input hidden
            document.getElementById('inputDurasi').value = totalMenit;

            // Tampilkan form simpan
            document.getElementById('btnStop').classList.add('d-none');
            document.getElementById('saveArea').classList.remove('d-none');
            
            // Ubah teks timer jadi hijau biar user tau sudah selesai
            document.getElementById('timer').style.color = "#198754"; 
        }
    </script>
</body>
</html>