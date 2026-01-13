<?php
include 'koneksi.php';

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tugas WHERE id = '$id'");
    header("Location: tugas.php");
    exit;
}


if (isset($_POST['simpan'])) {
    $id = $_POST['id'];
    
    $nama_matkul = $_POST['nama_matkul']; 
    $nama_tugas = $_POST['nama_tugas'];
    $deskripsi = $_POST['deskripsi'];
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];

    if ($id) {
      
        $query = "UPDATE tugas SET 
                    nama_matkul = '$nama_matkul',
                    nama_tugas = '$nama_tugas',
                    deskripsi = '$deskripsi',
                    deadline = '$deadline',
                    status = '$status'
                  WHERE id = '$id'";
    } else {
       
        $query = "INSERT INTO tugas (nama_matkul, nama_tugas, deskripsi, deadline, status) 
                  VALUES ('$nama_matkul', '$nama_tugas', '$deskripsi', '$deadline', '$status')";
    }

    $run = mysqli_query($conn, $query);

    if ($run) {
        echo "<script>alert('Berhasil disimpan!'); window.location='tugas.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>