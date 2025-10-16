<?php
// connect to database
require "./connect.php";

// make sure user click update button
if (isset($_POST["update"])) {
    // get unique id
    $id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;

    // get all input data sesuai tabel proyek
    $namaProyek = isset($_POST['nama_proyek']) ? trim($_POST['nama_proyek']) : '';
    $namaKlien  = isset($_POST['nama_klien']) ? trim($_POST['nama_klien']) : '';
    $deadline   = isset($_POST['deadline']) ? trim($_POST['deadline']) : '';
    $status     = isset($_POST['status']) ? trim($_POST['status']) : '';
    $biayaRaw   = isset($_POST['biaya']) ? $_POST['biaya'] : '';

    $allowedStatus = ['Berjalan', 'Selesai', 'Tertunda'];

    // Validasi sederhana
    if ($namaProyek === '' || $namaKlien === '') {
        echo "<script>alert('Nama proyek dan nama klien wajib diisi'); history.back();</script>";
        exit;
    }
    $deadlineObj = DateTime::createFromFormat('Y-m-d', $deadline);
    $dateErrors = DateTime::getLastErrors();
    if (!$deadlineObj || $dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0) {
        echo "<script>alert('Format deadline tidak valid. Gunakan YYYY-MM-DD'); history.back();</script>";
        exit;
    }
    if (!in_array($status, $allowedStatus, true)) {
        echo "<script>alert('Status tidak valid. Pilihan: Berjalan, Selesai, Tertunda'); history.back();</script>";
        exit;
    }
    if ($biayaRaw === '' || !is_numeric($biayaRaw)) {
        echo "<script>alert('Biaya harus berupa angka'); history.back();</script>";
        exit;
    }
    $biaya = (int)$biayaRaw;
    if ($biaya < 0) {
        echo "<script>alert('Biaya tidak boleh negatif'); history.back();</script>";
        exit;
    }

    // sql query prepared statement
    $sql = "UPDATE proyek SET nama_proyek = ?, nama_klien = ?, deadline = ?, status = ?, biaya = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        echo "<script>alert('Gagal menyiapkan query: " . htmlspecialchars(mysqli_error($conn)) . "'); history.back();</script>";
        exit;
    }
    mysqli_stmt_bind_param($stmt, 'ssssii', $namaProyek, $namaKlien, $deadline, $status, $biaya, $id);
    $ok = mysqli_stmt_execute($stmt);

    if ($ok && mysqli_stmt_affected_rows($stmt) >= 0) {
        header("Location: list_proyek.php");
        exit;
    } else {
        echo "<script>alert('Gagal memperbarui data: " . htmlspecialchars(mysqli_stmt_error($stmt)) . "'); history.back();</script>";
        exit;
    }
}
