<?php
// (1) Sertakan koneksi database dari yang sudah kalian buat yaa
require "connect.php";

// (2) Periksa apakah permintaan saat ini menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_POST['create'])) {
    // a. Ambil data sesuai skema tabel `proyek`
    $namaProyek = isset($_POST['nama_proyek']) ? trim($_POST['nama_proyek']) : '';
    $namaKlien  = isset($_POST['nama_klien']) ? trim($_POST['nama_klien']) : '';
    $deadline   = isset($_POST['deadline']) ? trim($_POST['deadline']) : '';
    $status     = isset($_POST['status']) ? trim($_POST['status']) : '';
    $biayaRaw   = isset($_POST['biaya']) ? $_POST['biaya'] : '';

    // b. Validasi sederhana
    $allowedStatus = ['Berjalan', 'Selesai', 'Tertunda'];

    // Validasi nama proyek & klien tidak kosong
    if ($namaProyek === '' || $namaKlien === '') {
        echo "<script>alert('Nama proyek dan nama klien wajib diisi'); history.back();</script>";
        exit;
    }

    // Validasi format tanggal (YYYY-MM-DD)
    $deadlineObj = DateTime::createFromFormat('Y-m-d', $deadline);
    $dateErrors = DateTime::getLastErrors();
    if (!$deadlineObj || $dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0) {
        echo "<script>alert('Format deadline tidak valid. Gunakan YYYY-MM-DD'); history.back();</script>";
        exit;
    }

    // Validasi status sesuai ENUM
    if (!in_array($status, $allowedStatus, true)) {
        echo "<script>alert('Status tidak valid. Pilihan: Berjalan, Selesai, Tertunda'); history.back();</script>";
        exit;
    }

    // Validasi biaya sebagai integer non-negatif
    if ($biayaRaw === '' || !is_numeric($biayaRaw)) {
        echo "<script>alert('Biaya harus berupa angka'); history.back();</script>";
        exit;
    }
    $biaya = (int)$biayaRaw;
    if ($biaya < 0) {
        echo "<script>alert('Biaya tidak boleh bernilai negatif'); history.back();</script>";
        exit;
    }

    // (4) Gunakan Prepared Statement untuk keamanan
    $sql = "INSERT INTO proyek (nama_proyek, nama_klien, deadline, status, biaya) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        echo "<script>alert('Gagal menyiapkan query: " . htmlspecialchars(mysqli_error($conn)) . "'); history.back();</script>";
        exit;
    }

    mysqli_stmt_bind_param($stmt, 'ssssi', $namaProyek, $namaKlien, $deadline, $status, $biaya);
    $execOk = mysqli_stmt_execute($stmt);

    // (5) Kondisi jika eksekusi query berhasil
    if ($execOk && mysqli_stmt_affected_rows($stmt) > 0) {
        // TODO: Ubah redirect ke halaman daftar proyek yang sesuai bila sudah tersedia
        header('Location: list_proyek.php');
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan data: " . htmlspecialchars(mysqli_stmt_error($stmt)) . "'); history.back();</script>";
        exit;
    }
}
